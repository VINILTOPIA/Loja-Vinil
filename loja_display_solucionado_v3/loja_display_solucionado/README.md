# Loja Display — E-commerce de Discos de Vinil

Plataforma completa de venda de discos de vinil com vitrine interativa, carrinho de compras, checkout com integração **ViaCEP**, pagamento via **Pix** ou **Cartão de Crédito**, painel administrativo com gráficos, gestão de **Categorias**, **Fornecedores**, **Equipe** e geração de **Extrato Gerencial em PDF formatado nas normas ABNT (NBR 14724 / NBR 6023)** via **Composer (Dompdf)**.

## Funcionalidades integradas nesta versão
1. **Extrato Gerencial PDF em Norma ABNT via Composer (`dompdf/dompdf`):**
   - No painel administrativo, o botão **Gerar Extrato PDF (ABNT)** aciona `AdminController::extratoPdf()`, que carrega `vendor/autoload.php` e renderiza o relatório completo em papel A4 com margens ABNT (3 cm superior/esquerda, 2 cm inferior/direita), Capa, Folha de Rosto, Sumário, Seções numeradas, Tabelas padrão IBGE/ABNT e Referências (NBR 6023).
2. **Criação e Gestão de Categorias (`+ Categorias`):**
   - Nova aba integrada no painel administrativo para criar, ativar ou desativar gêneros musicais (Rock, Pop, Hip Hop, MPB, Eletrônica, Jazz, etc.).
3. **Área de Fornecedores & Gravadoras (`Fornecedores`):**
   - Cadastro completo de fornecedores com preenchimento automático de endereço via **API ViaCEP** e vínculo direto no formulário de cadastro/edição de discos.
4. **Remoção do Validador de CPF:**
   - O campo CPF tornou-se opcional e livre de bloqueios matemáticos no cadastro e no checkout.
5. **Integração API ViaCEP:**
   - Consulta automática em tempo real (`https://viacep.com.br/ws/{cep}/json/` com proxy PHP interno `index.php?action=api_cep`) integrada no **Checkout**, no **Cadastro de Clientes** e no **Cadastro de Fornecedores**.

## Instalação (XAMPP + Composer)
1. Substitua a pasta `loja_display_solucionado` em `C:\xampp\htdocs\` pelo conteúdo deste ZIP.
2. Abra o terminal na pasta do projeto e execute:
   ```bash
   composer install
   ```
   *(Caso o Composer já tenha sido executado ou `vendor/` esteja presente, o PDF ABNT será baixado/aberto diretamente pelo Dompdf).*
