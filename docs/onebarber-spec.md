# OneBarber — Especificação de Produto (SaaS B2B para Barbearias)

## 1) Visão de Negócio

### 1.1 Proposta de valor
O OneBarber é um SaaS B2B completo para barbearias de pequeno e médio porte, que centraliza agenda, financeiro, marketing e indicadores em um único painel simples e rápido de usar. O objetivo é aumentar a taxa de ocupação, reduzir faltas, melhorar o controle de caixa e elevar a fidelização de clientes.

### 1.2 Principais dores resolvidas
- **Agenda desorganizada**: conflitos de horários, faltas e baixa ocupação.
- **Controle financeiro fragmentado**: caixa manual, comissões inconsistentes e baixa visibilidade de margem.
- **Baixa fidelização**: falta de campanhas e relacionamento contínuo.
- **Pouca visibilidade do negócio**: ausência de indicadores claros para decisão.
- **Processos manuais**: cadastro, confirmação e pós-atendimento sem automação.

### 1.3 Diferenciais competitivos
- **Agenda inteligente** com regras de disponibilidade, bloqueios e confirmações automatizadas.
- **Comissões e metas** nativas por profissional e por serviço.
- **Painéis e relatórios acionáveis** (receita, ocupação, ticket médio, churn de clientes).
- **UX otimizada para balcão** (fluxos rápidos em poucos cliques).
- **Multi-tenant com escalabilidade** e isolamento por barbearia.

### 1.4 Modelo de monetização
- **Planos mensais** por unidade/barbearia (recorrência):
  - **Essencial**: cadastro, agenda, caixa e relatórios básicos.
  - **Profissional**: comissões, campanhas de fidelização, indicadores avançados.
  - **Enterprise**: multi-unidades, integrações e SLA.
- **Upsell**: módulos adicionais (WhatsApp oficial, assinaturas de clientes, BI avançado).
- **Recorrência**: cobrança mensal com desconto anual.

## 2) Módulos do Sistema

### 2.1 Cadastro
- **Clientes**: dados pessoais, histórico de atendimentos, preferências, aniversários.
- **Profissionais**: agenda, serviços habilitados, comissões e metas.
- **Produtos**: estoque, custo, margem e movimentações.

### 2.2 Agenda inteligente
- Regras de disponibilidade por profissional e por serviço.
- Bloqueios e feriados configuráveis.
- Confirmação automática (SMS/WhatsApp/email).
- Lista de espera e reagendamento rápido.
- Visualização diária, semanal e por cadeira.

### 2.3 Financeiro (Caixa, Lançamentos, Comissões)
- **Caixa diário** com entradas/saídas, fechamento e conciliação.
- **Lançamentos** categorizados (serviços, produtos, despesas).
- **Comissões automáticas** por serviço/profissional.
- **Fluxo de caixa** projetado.

### 2.4 Relatórios e Indicadores
- Receita diária/mensal e ticket médio.
- Taxa de ocupação por profissional.
- Clientes ativos/inativos e frequência de retorno.
- Margem por serviço e produto.

### 2.5 Marketing e Fidelização
- Campanhas segmentadas (aniversário, retorno, inativos).
- Programa de pontos/fidelidade.
- Cupons e promoções.
- Comunicação automatizada pós-atendimento.

### 2.6 Usuários, Permissões e Segurança
- Perfis de acesso (admin, gerente, recepção, profissional).
- Permissões granulares por módulo.
- Logs de atividades e auditoria.
- Autenticação segura com 2FA opcional.

## 3) Fluxos Operacionais

### 3.1 Fluxo do cliente (cadastro → atendimento)
1. Recepção cadastra cliente ou identifica existente.
2. Seleção de serviço e profissional disponível.
3. Agendamento com confirmação automática.
4. Check-in no dia do atendimento.
5. Finalização do serviço + pagamento.
6. Registro no histórico e disparo de mensagem pós-atendimento.

### 3.2 Fluxo financeiro completo
1. Registro automático de vendas (serviços/produtos).
2. Categorização de entradas e despesas.
3. Cálculo de comissões e metas.
4. Fechamento diário com conciliação.
5. Relatórios mensais de receita, margem e fluxo.

### 3.3 Fluxo de onboarding da barbearia
1. Cadastro da barbearia e escolha do plano.
2. Configuração inicial (serviços, preços, profissionais).
3. Importação de clientes (CSV).
4. Treinamento rápido (vídeos e tour guiado).
5. Primeira agenda ativa em menos de 1 hora.

## 4) Experiência do Usuário (UX)

- **Interface simples e intuitiva** com foco em velocidade.
- **Layout em cards e dashboards** para visão rápida.
- **Ações rápidas** (novo agendamento, novo cliente, registrar pagamento).
- **Fluxos curtos** para balcão: poucos cliques para concluir o atendimento.

## 5) Arquitetura Técnica

### 5.1 Backend
- **API REST** (Laravel) com autenticação JWT/Sanctum.
- **Banco de dados relacional** (PostgreSQL/MySQL).
- **Regras de negócio** centralizadas (agenda, comissões, caixa).
- **Workers** para notificações e campanhas.

### 5.2 Frontend
- **Painel web** (Vue 3) com dashboards, listagens e modais.
- Páginas principais: agenda, clientes, financeiro, relatórios, marketing.
- **Componentes reutilizáveis** para cards e tabelas.

### 5.3 Multi-tenant
- **Isolamento por barbearia** via tenant_id em todas as tabelas.
- Middleware de tenant para garantir separação de dados.
- Configurações específicas por barbearia (serviços, comissões, branding).

### 5.4 Segurança e controle de acesso
- RBAC por perfil e permissões finas.
- Logs de auditoria e monitoramento.
- Backups automáticos e criptografia em repouso.

## 6) Métricas do SaaS

### 6.1 Métricas financeiras
- **MRR** (Receita Recorrente Mensal).
- **Churn** de clientes (barbearias).
- **LTV** (valor vitalício por cliente).
- **CAC** (custo de aquisição).

### 6.2 Métricas de uso
- Número de agendamentos por mês.
- Taxa de ocupação por profissional.
- Ticket médio por atendimento.
- Retorno de clientes (frequência).

## 7) Roadmap

### 7.1 MVP
- Cadastro básico (clientes, profissionais, serviços).
- Agenda com confirmação automática.
- Caixa simples e relatórios básicos.

### 7.2 Versão 1.0
- Comissões automáticas.
- Marketing e fidelização.
- Indicadores avançados.

### 7.3 Futuro
- App mobile para clientes.
- Integrações com gateways de pagamento.
- BI avançado com IA (previsão de demanda).
- Marketplace de produtos e fornecedores.
