<?php
// action => [Controller, método]. Toda URL é index.php?action=<nome>.
return [
    // Vitrine pública & Detalhe do Produto
    'home'                             => ['ProdutoController', 'listarDiscos'],
    'produto'                          => ['ProdutoController', 'detalhe'],

    // Carrinho e Checkout (exclusivo para clientes)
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

    // Painel Administrativo & Vendedor (Gráficos, Balanços, Pedidos e Extrato PDF)
    'admin'                            => ['AdminController', 'index'],
    'admin_relatorio_pdf'              => ['AdminController', 'relatorioPdf'],
    'admin_usuarios'                   => ['UsuarioController', 'listarEquipe'],
    'admin_usuario_salvar'             => ['UsuarioController', 'salvarEquipe'],
    'admin_usuario_status'             => ['UsuarioController', 'alterarStatus'],
    'admin_pedido_status'              => ['AdminController', 'atualizarPedido'],

    // Gestão de Produtos (Adicionar, Editar, Desativar/Reativar e Excluir)
    'admin_gestao_produtos'            => ['ProdutoController', 'listarGestao'],
    'admin_produto_novo'               => ['ProdutoController', 'novo'],
    'admin_produto_salvar'             => ['ProdutoController', 'salvar'],
    'admin_produto_editar'             => ['ProdutoController', 'editar'],
    'admin_produto_excluir'            => ['ProdutoController', 'excluir'],
    'admin_produto_deletar_definitivo' => ['ProdutoController', 'deletarDefinitivo'],
];
