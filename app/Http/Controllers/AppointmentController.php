<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Commission;
use App\Models\FinancialEntry;
use App\Models\Professional;
use App\Models\Service;
use App\Models\Customer;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        try {
            $barbershopId = $request->attributes->get('barbershop_id');
            $query = Appointment::with(['customer', 'professional', 'service'])
                ->where('barbershop_id', $barbershopId);

            if ($request->filled('date')) {
                $query->whereDate('scheduled_at', $request->input('date'));
            }

            if ($request->filled('status')) {
                $query->where('status', $request->input('status'));
            }

            $appointments = $query->orderBy('scheduled_at')->get();

            return response()->json([
                'success' => true,
                'data' => $appointments,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar agendamentos: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'customer_id' => 'required|exists:customers,id',
                'professional_id' => 'required|exists:professionals,id',
                'service_id' => 'required|exists:services,id',
                'scheduled_at' => 'required|date',
                'duration_minutes' => 'required|integer|min:10',
                'status' => 'nullable|string|max:30',
                'price' => 'required|numeric|min:0',
                'payment_status' => 'nullable|string|max:30',
                'notes' => 'nullable|string',
            ]);

            $validated['barbershop_id'] = $request->attributes->get('barbershop_id');

            $this->assertTenantRelations(
                $validated['barbershop_id'],
                $validated['customer_id'],
                $validated['professional_id'],
                $validated['service_id']
            );

            $appointment = Appointment::create($validated);

            $this->createCommission($appointment);
            $this->createFinancialEntry($appointment, $request);

            return response()->json([
                'success' => true,
                'message' => 'Agendamento criado com sucesso',
                'data' => $appointment->load(['customer', 'professional', 'service']),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar agendamento: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show(Request $request, Appointment $appointment)
    {
        try {
            $this->ensureTenant($request, $appointment->barbershop_id);

            return response()->json([
                'success' => true,
                'data' => $appointment->load(['customer', 'professional', 'service', 'commission', 'financialEntries']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar agendamento: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, Appointment $appointment)
    {
        try {
            $this->ensureTenant($request, $appointment->barbershop_id);

            $validated = $request->validate([
                'customer_id' => 'required|exists:customers,id',
                'professional_id' => 'required|exists:professionals,id',
                'service_id' => 'required|exists:services,id',
                'scheduled_at' => 'required|date',
                'duration_minutes' => 'required|integer|min:10',
                'status' => 'nullable|string|max:30',
                'price' => 'required|numeric|min:0',
                'payment_status' => 'nullable|string|max:30',
                'notes' => 'nullable|string',
            ]);

            $this->assertTenantRelations(
                $appointment->barbershop_id,
                $validated['customer_id'],
                $validated['professional_id'],
                $validated['service_id']
            );

            $appointment->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Agendamento atualizado com sucesso',
                'data' => $appointment->load(['customer', 'professional', 'service']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar agendamento: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Request $request, Appointment $appointment)
    {
        try {
            $this->ensureTenant($request, $appointment->barbershop_id);

            $appointment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Agendamento removido com sucesso',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover agendamento: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function createCommission(Appointment $appointment): void
    {
        $professional = Professional::find($appointment->professional_id);

        if (!$professional) {
            return;
        }

        $amount = ($appointment->price * $professional->commission_rate) / 100;

        Commission::updateOrCreate(
            [
                'appointment_id' => $appointment->id,
                'professional_id' => $appointment->professional_id,
            ],
            [
                'barbershop_id' => $appointment->barbershop_id,
                'amount' => $amount,
                'status' => 'pending',
            ]
        );
    }

    private function createFinancialEntry(Appointment $appointment, Request $request): void
    {
        if ($appointment->payment_status !== 'paid') {
            return;
        }

        $service = Service::find($appointment->service_id);

        FinancialEntry::create([
            'barbershop_id' => $appointment->barbershop_id,
            'appointment_id' => $appointment->id,
            'created_by' => $request->user()?->id,
            'type' => 'income',
            'category' => $service?->name ?? 'Serviço',
            'description' => 'Pagamento do agendamento #' . $appointment->id,
            'amount' => $appointment->price,
            'payment_method' => $request->input('payment_method'),
            'paid_at' => now(),
        ]);
    }

    private function ensureTenant(Request $request, int $barbershopId): void
    {
        $currentBarbershop = $request->attributes->get('barbershop_id');

        if ($currentBarbershop !== $barbershopId) {
            abort(403, 'Acesso negado para este agendamento.');
        }
    }

    private function assertTenantRelations(
        int $barbershopId,
        int $customerId,
        int $professionalId,
        int $serviceId
    ): void {
        $customer = Customer::find($customerId);
        $professional = Professional::find($professionalId);
        $service = Service::find($serviceId);

        if (!$customer || $customer->barbershop_id !== $barbershopId) {
            abort(422, 'Cliente não pertence à barbearia.');
        }

        if (!$professional || $professional->barbershop_id !== $barbershopId) {
            abort(422, 'Profissional não pertence à barbearia.');
        }

        if (!$service || $service->barbershop_id !== $barbershopId) {
            abort(422, 'Serviço não pertence à barbearia.');
        }
    }
}
