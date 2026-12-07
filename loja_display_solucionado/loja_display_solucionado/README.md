# Loja Display — E-commerce de Discos de Vinil

Plataforma completa de venda de discos de vinil com vitrine interativa, carrinho de compras, checkout com validação de **CPF**, pagamento via **Pix** ou **Cartão de Crédito**, cadastro livre para clientes, balanços financeiros, gráficos e gestão completa de catálogo (**Adicionar**, **Editar**, **Desativar/Reativar** e **Excluir** discos).

## O que foi corrigido e aprimorado
1. **Auto-migração inteligente do banco (`config/conexao.php`):**
   - Corrige automaticamente o erro `Unknown column 'cpf' in 'field list'` e demais diferenças de esquema caso exista um banco antigo no MySQL/XAMPP, adicionando `cpf`, `ano_lancamento`, colunas de pagamento e populando os **23 discos de vinil** (Rock, Pop, Hip Hop, MPB e Eletrônica) e os usuários padrão automaticamente na primeira abertura.
2. **Título, Data/Ano de Lançamento e Preço em todos os discos:**
   - Todos os discos exibem título, artista, gênero, ano de lançamento e preço na vitrine, página de detalhes, carrinho, pedidos e gestão administrativa.
3. **Painel Administrativo com Balanços, Gráficos e Gestão Completa de Produtos:**
   - **Balanço Financeiro & Patrimônio:** Faturamento do mês atual, ticket médio, valor imobilizado em estoque, pagamentos pendentes e cancelamentos/reembolsos.
   - **4 Gráficos Interativos (Chart.js):** Receita dos últimos 6 meses, estoque por gênero, vendas por forma de pagamento e discos mais vendidos.
   - **Gestão de Produtos (`Gerenciar discos`):** Adicionar novo disco, editar preço/estoque/ano/capa, **Desativar/Reativar** (oculta da vitrine preservando histórico) e **Excluir** (remove definitivamente discos sem vendas).
4. **Acesso rápido na tela de Login (`Entrar`):**
   - Botões de preenchimento automático para **Admin**, **Vendedor** e **Cliente**.

## Contas de Acesso (Senha: `123456`)
- **Administrador:** `admin@vinil.com` / `123456`
- **Vendedor:** `vendedor@vinil.com` / `123456`
- **Cliente:** `cliente@vinil.com` / `123456`

## Instalação (XAMPP)
1. Extraia a pasta `loja_display_solucionado` dentro de `C:\xampp\htdocs\`.
2. Acesse `http://localhost/loja_display_solucionado/` (o banco de dados `loja_display` e todas as tabelas são criados e migrados automaticamente).
3. Caso prefira importar manualmente via **phpMyAdmin**, utilize `database/banco_completo.sql`.
