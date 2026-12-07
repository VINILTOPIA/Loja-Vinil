<?php
// action => [Controller, método]. Toda URL é index.php?action=<nome>.
return [
    'home'                             => ['ProdutoController', 'listarDiscos'],
    'produto'                          => ['ProdutoController', 'detalhe'],

    'api_cep'                          => ['AdminController', 'consultarCep'],

    'carrinho'                         => ['CarrinhoController', 'index'],
    'carrinho_adicionar'               => ['CarrinhoController', 'adicionar'],
    'carrinho_atualizar'               => ['CarrinhoController', 'atualizar'],
    'carrinho_remover'                 => ['CarrinhoController', 'remover'],
    'checkout'                         => ['CarrinhoController', 'checkout'],
    'finalizar_compra'                 => ['CarrinhoController', 'finalizar'],
    'meus_pedidos'                     => ['CarrinhoController', 'meusPedidos'],

    'login'                            => ['UsuarioController', 'login'],
    'autenticar'                       => ['UsuarioController', 'autenticar'],
    'cadastro'                         => ['UsuarioController', 'cadastro'],
    'registrar'                        => ['UsuarioController', 'registrar'],
    'logout'                           => ['UsuarioController', 'logout'],

    'admin'                            => ['AdminController', 'index'],
    'admin_extrato_pdf'                => ['AdminController', 'extratoPdf'],
    'admin_usuarios'                   => ['UsuarioController', 'listarEquipe'],
    'admin_usuario_salvar'             => ['UsuarioController', 'salvarEquipe'],
    'admin_usuario_status'             => ['UsuarioController', 'alterarStatus'],
    'admin_pedido_status'              => ['AdminController', 'atualizarPedido'],

    'admin_categorias'                 => ['AdminController', 'listarCategorias'],
    'admin_categoria_salvar'           => ['AdminController', 'salvarCategoria'],
    'admin_categoria_status'           => ['AdminController', 'alterarStatusCategoria'],

    'admin_fornecedores'               => ['AdminController', 'listarFornecedores'],
    'admin_fornecedor_salvar'          => ['AdminController', 'salvarFornecedor'],
    'admin_fornecedor_status'          => ['AdminController', 'alterarStatusFornecedor'],
    'admin_fornecedor_entrada'         => ['AdminController', 'registrarEntradaFornecedor'],

    'admin_gestao_produtos'            => ['ProdutoController', 'listarGestao'],
    'admin_produto_novo'               => ['ProdutoController', 'novo'],
    'admin_produto_salvar'             => ['ProdutoController', 'salvar'],
    'admin_produto_editar'             => ['ProdutoController', 'editar'],
    'admin_produto_excluir'            => ['ProdutoController', 'excluir'],
    'admin_produto_deletar_definitivo' => ['ProdutoController', 'deletarDefinitivo'],
];
