# Loja Display — E-commerce de Discos de Vinil

Plataforma completa de venda de discos de vinil com vitrine interativa, carrinho de compras, checkout com validação de **CPF**, pagamento via **Pix** ou **Cartão de Crédito**, cadastro livre para clientes, balanços financeiros, gráficos interativos, extrato gerencial em **PDF** e gestão completa de catálogo (**Adicionar**, **Editar**, **Desativar/Reativar** e **Excluir** discos).

## Melhorias e correções aplicadas
1. **Remoção total de itens legados não-discos (iPhones, Galaxy, Motorola, etc.):**
   - Limpeza automática no banco de dados de todos os celulares, categorias antigas e vendas/movimentações vinculadas a eles.
   - Todas as consultas de vitrine, estoque, movimentações e gestão filtram exclusivamente `tipo = 'vinil'`.
2. **Separação estrita entre Cliente e Equipe (Admin/Vendedor):**
   - Contas de **Administrador** e **Vendedor** não exibem nem acessam as rotas de compra (`Carrinho` e `Meus pedidos`), mantendo foco exclusivo na operação administrativa.
3. **Segurança no Login (`Entrar`):**
   - Removidos quaisquer botões ou dicas expondo e-mail e senha na interface pública de login ou cadastro.
4. **Extrato Gerencial em PDF (`📄 Gerar Extrato PDF`):**
   - Disponível no painel administrativo (`Administração`), gera um documento executivo completo com balanço financeiro, indicadores gráficos (Chart.js), inventário completo de discos, pedidos recentes e movimentações de estoque pronto para salvar em PDF ou imprimir.

## Instalação (XAMPP)
1. Extraia a pasta `loja_display_solucionado` dentro de `C:\xampp\htdocs\`.
2. Inicie o **Apache** e o **MySQL** no XAMPP e acesse `http://localhost/loja_display_solucionado/`.
