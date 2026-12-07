<?php
// action => [Controller, método]. Toda URL é index.php?action=<nome>.
return [
    // Vitrine pública & Detalhe do Produto
    'home'                             => ['ProdutoController', 'listarDiscos'],
    'produto'                          => ['ProdutoController', 'detalhe'],

    // API interna proxy/consulta ViaCEP
    'api_cep'                          => ['AdminController', 'consultarCep'],

    // Carrinho e Checkout (Pix, Cartão e Endereço ViaCEP)
    'carrinho'                         => ['CarrinhoController', 'index'],
    'carrinho_adicionar'               => ['CarrinhoController', 'adicionar'],
    'carrinho_atualizar'               => ['CarrinhoController', 'atualizar'],
    'carrinho_remover'                 => ['CarrinhoController', 'remover'],
    'checkout'                         => ['CarrinhoController', 'checkout'],
    'finalizar_compra'                 => ['CarrinhoController', 'finalizar'],
    'meus_pedidos'                     => ['CarrinhoController', 'meusPedidos'],

    // Autenticação e Cadastro
    'login'                            => ['UsuarioController', 'login'],
    'autenticar'                       => ['UsuarioController', 'autenticar'],
    'cadastro'                         => ['UsuarioController', 'cadastro'],
    'registrar'                        => ['UsuarioController', 'registrar'],
    'logout'                           => ['UsuarioController', 'logout'],

    // Painel Administrativo & Vendedor (Gráficos, Balanços, Pedidos e Extrato PDF ABNT via Composer)
    'admin'                            => ['AdminController', 'index'],
    'admin_extrato_pdf'                => ['AdminController', 'extratoPdf'],
    'admin_usuarios'                   => ['UsuarioController', 'listarEquipe'],
    'admin_usuario_salvar'             => ['UsuarioController', 'salvarEquipe'],
    'admin_usuario_status'             => ['UsuarioController', 'alterarStatus'],
    'admin_pedido_status'              => ['AdminController', 'atualizarPedido'],

    // Gestão de Categorias (Gêneros Musicais)
    'admin_categorias'                 => ['AdminController', 'listarCategorias'],
    'admin_categoria_salvar'           => ['AdminController', 'salvarCategoria'],
    'admin_categoria_status'           => ['AdminController', 'alterarStatusCategoria'],

    // Gestão de Fornecedores & Entradas de Mercadorias (com ViaCEP)
    'admin_fornecedores'               => ['AdminController', 'listarFornecedores'],
    'admin_fornecedor_salvar'          => ['AdminController', 'salvarFornecedor'],
    'admin_fornecedor_status'          => ['AdminController', 'alterarStatusFornecedor'],
    'admin_entradas'                   => ['AdminController', 'listarEntradas'],
    'admin_entrada_salvar'             => ['AdminController', 'salvarEntradaFornecedor'],

    // Gestão de Produtos (Discos de Vinil)
    'admin_gestao_produtos'            => ['ProdutoController', 'listarGestao'],
    'admin_produto_novo'               => ['ProdutoController', 'novo'],
    'admin_produto_salvar'             => ['ProdutoController', 'salvar'],
    'admin_produto_editar'             => ['ProdutoController', 'editar'],
    'admin_produto_excluir'            => ['ProdutoController', 'excluir'],
    'admin_produto_deletar_definitivo' => ['ProdutoController', 'deletarDefinitivo'],
];
