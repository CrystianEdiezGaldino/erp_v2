<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class MenuHelper
{
    /**
     * Estrutura do menu com permissões necessárias
     */
    public static function getMenuStructure()
    {
        return [
            'dashboard' => [
                'title' => 'Menu Principal',
                'items' => [
                    [
                        'name' => 'Dashboard',
                        'route' => 'dashboard',
                        'icon' => 'bi-house-door',
                        'permission' => 'dashboard.view'
                    ]
                ]
            ],
            'pdv' => [
                'title' => 'Caixa/PDV',
                'items' => [
                    [
                        'name' => 'Caixa',
                        'route' => 'cash.index',
                        'icon' => 'bi-cash-stack',
                        'permission' => 'cash.view'
                    ],
                    [
                        'name' => 'Vendas (PDV)',
                        'route' => 'sales.index',
                        'icon' => 'bi-cart3',
                        'permission' => 'sales.view'
                    ],
                    [
                        'name' => 'Métodos de Pagamento',
                        'route' => 'payment-methods.index',
                        'icon' => 'bi-credit-card',
                        'permission' => 'payment_methods.view'
                    ]
                ]
            ],
            'products' => [
                'title' => 'Produtos',
                'items' => [
                    [
                        'name' => 'Categorias',
                        'route' => 'products.categories.index',
                        'icon' => 'bi-tags',
                        'permission' => 'categories.view'
                    ],
                    [
                        'name' => 'Produtos',
                        'route' => 'products.products.index',
                        'icon' => 'bi-box-seam',
                        'permission' => 'products.view'
                    ]
                ]
            ],
            'inventory' => [
                'title' => 'Estoque',
                'items' => [
                    [
                        'name' => 'Ingredientes',
                        'route' => 'ingredients.ingredients.index',
                        'icon' => 'bi-egg',
                        'permission' => 'ingredients.view'
                    ],
                    [
                        'name' => 'Fornecedores',
                        'route' => 'suppliers.suppliers.index',
                        'icon' => 'bi-truck',
                        'permission' => 'suppliers.index'
                    ],
                    [
                        'name' => 'Controle de Estoque',
                        'route' => 'stock.index',
                        'icon' => 'bi-boxes',
                        'permission' => 'stock.view'
                    ]
                ]
            ],
            'reports' => [
                'title' => 'Relatórios',
                'items' => [
                    [
                        'name' => 'Vendas',
                        'route' => 'reports.sales',
                        'icon' => 'bi-graph-up',
                        'permission' => 'reports.sales'
                    ],
                    [
                        'name' => 'Financeiro',
                        'route' => 'reports.financial',
                        'icon' => 'bi-currency-dollar',
                        'permission' => 'reports.financial'
                    ],
                    [
                        'name' => 'Desempenho',
                        'route' => 'reports.performance',
                        'icon' => 'bi-speedometer2',
                        'permission' => 'reports.performance'
                    ],
                    [
                        'name' => 'Movimentação',
                        'route' => 'reports.movements',
                        'icon' => 'bi-bar-chart',
                        'permission' => 'reports.movements'
                    ],
                    [
                        'name' => 'Estoque',
                        'route' => 'reports.stock',
                        'icon' => 'bi-clipboard-data',
                        'permission' => 'reports.stock'
                    ]
                ]
            ],
            'system' => [
                'title' => 'Sistema',
                'items' => [
                    [
                        'name' => 'Usuários',
                        'route' => 'system.users.index',
                        'icon' => 'bi-people',
                        'permission' => 'users.view'
                    ],
                    [
                        'name' => 'Papéis e Permissões',
                        'route' => 'system.roles.index',
                        'icon' => 'bi-shield-check',
                        'permission' => 'roles.view'
                    ],
                    [
                        'name' => 'Configurações',
                        'route' => 'system.settings.index',
                        'icon' => 'bi-gear',
                        'permission' => 'settings.view'
                    ]
                ]
            ]
        ];
    }

    /**
     * Filtra o menu baseado nas permissões do usuário
     */
    public static function getFilteredMenu()
    {
        $user = Auth::user();
        $menuStructure = self::getMenuStructure();
        $filteredMenu = [];

        foreach ($menuStructure as $sectionKey => $section) {
            $filteredItems = [];

            foreach ($section['items'] as $item) {
                // Se o usuário tem a permissão ou é admin, adiciona o item
                if (self::hasPermission($item['permission'])) {
                    $filteredItems[] = $item;
                }
            }

            // Se há itens visíveis na seção, adiciona a seção
            if (!empty($filteredItems)) {
                $filteredMenu[$sectionKey] = [
                    'title' => $section['title'],
                    'items' => $filteredItems
                ];
            }
        }

        return $filteredMenu;
    }

    /**
     * Verifica se o usuário tem uma permissão específica
     */
    public static function hasPermission($permission)
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        // Se é admin, tem todas as permissões
        if ($user->hasRole('admin')) {
            return true;
        }

        // Verifica se tem a permissão específica
        return $user->hasPermission($permission);
    }

    /**
     * Verifica se a rota atual está ativa
     */
    public static function isRouteActive($routeName)
    {
        if (is_array($routeName)) {
            foreach ($routeName as $route) {
                if (request()->routeIs($route . '*')) {
                    return true;
                }
            }
            return false;
        }

        return request()->routeIs($routeName . '*');
    }

    /**
     * Retorna os itens do menu formatados para o layout
     */
    public static function getMenuItems()
    {
        $user = Auth::user();
        $menuItems = [];

        // Para simplificar, vamos verificar se o usuário está autenticado
        // Se tiver sistema de permissões implementado, descomentar as verificações
        $isAuthenticated = $user !== null;

        // Dashboard
        if ($isAuthenticated) {
            $menuItems[] = [
                'id' => 'dashboard',
                'name' => 'Dashboard',
                'route' => 'dashboard',
                'icon' => 'layout-dashboard'
            ];
        }

        // Vendas & Caixa
        $salesSubmenu = [];
        if ($isAuthenticated) {
            $salesSubmenu[] = [
                'id' => 'sales',
                'name' => 'PDV / Vendas',
                'route' => 'sales.index',
                'icon' => 'shopping-cart'
            ];
            $salesSubmenu[] = [
                'id' => 'cash',
                'name' => 'Caixa',
                'route' => 'cash.index',
                'icon' => 'dollar-sign'
            ];
            $salesSubmenu[] = [
                'id' => 'cash-movements',
                'name' => 'Movimentações',
                'route' => 'cash.movements',
                'icon' => 'arrow-left-right'
            ];
            $salesSubmenu[] = [
                'id' => 'payment-methods',
                'name' => 'Métodos de Pagamento',
                'route' => 'payment-methods.index',
                'icon' => 'credit-card'
            ];
        }
        if (!empty($salesSubmenu)) {
            $menuItems[] = [
                'id' => 'vendas',
                'name' => 'Vendas',
                'icon' => 'shopping-bag',
                'submenu' => $salesSubmenu
            ];
        }

        // Produtos
        $productsSubmenu = [];
        if ($isAuthenticated) {
            $productsSubmenu[] = [
                'id' => 'categories',
                'name' => 'Categorias',
                'route' => 'products.categories.index',
                'icon' => 'tags'
            ];
            $productsSubmenu[] = [
                'id' => 'products',
                'name' => 'Produtos',
                'route' => 'products.products.index',
                'icon' => 'package'
            ];
        }
        if (!empty($productsSubmenu)) {
            $menuItems[] = [
                'id' => 'produtos',
                'name' => 'Produtos',
                'icon' => 'box',
                'submenu' => $productsSubmenu
            ];
        }

        // Estoque
        $stockSubmenu = [];
        if ($isAuthenticated) {
            $stockSubmenu[] = [
                'id' => 'stock',
                'name' => 'Controle de Estoque',
                'route' => 'stock.index',
                'icon' => 'warehouse'
            ];
            $stockSubmenu[] = [
                'id' => 'stock-movements',
                'name' => 'Movimentações',
                'route' => 'stock.movements',
                'icon' => 'arrow-up-down'
            ];
            $stockSubmenu[] = [
                'id' => 'stock-adjustments',
                'name' => 'Ajustes',
                'route' => 'stock.adjustments',
                'icon' => 'sliders'
            ];
            $stockSubmenu[] = [
                'id' => 'ingredients',
                'name' => 'Ingredientes',
                'route' => 'ingredients.ingredients.index',
                'icon' => 'cookie'
            ];
            $stockSubmenu[] = [
                'id' => 'suppliers',
                'name' => 'Fornecedores',
                'route' => 'suppliers.suppliers.index',
                'icon' => 'truck'
            ];
        }
        if (!empty($stockSubmenu)) {
            $menuItems[] = [
                'id' => 'estoque',
                'name' => 'Estoque',
                'icon' => 'package-open',
                'submenu' => $stockSubmenu
            ];
        }

        // Relatórios
        $reportsSubmenu = [];
        if ($isAuthenticated) {
            $reportsSubmenu[] = [
                'id' => 'reports-daily',
                'name' => 'Relatório Diário',
                'route' => 'reports.daily',
                'icon' => 'calendar'
            ];
            $reportsSubmenu[] = [
                'id' => 'reports-sales',
                'name' => 'Vendas',
                'route' => 'reports.sales',
                'icon' => 'trending-up'
            ];
            $reportsSubmenu[] = [
                'id' => 'reports-stock',
                'name' => 'Estoque',
                'route' => 'reports.stock',
                'icon' => 'package-check'
            ];
            $reportsSubmenu[] = [
                'id' => 'reports-movements',
                'name' => 'Movimentações',
                'route' => 'reports.movements',
                'icon' => 'repeat'
            ];
            $reportsSubmenu[] = [
                'id' => 'reports-financial',
                'name' => 'Financeiro',
                'route' => 'reports.financial',
                'icon' => 'dollar-sign'
            ];
            $reportsSubmenu[] = [
                'id' => 'reports-performance',
                'name' => 'Desempenho',
                'route' => 'reports.performance',
                'icon' => 'activity'
            ];
        }
        if (!empty($reportsSubmenu)) {
            $menuItems[] = [
                'id' => 'relatorios',
                'name' => 'Relatórios',
                'icon' => 'bar-chart-3',
                'submenu' => $reportsSubmenu
            ];
        }

        // Sistema
        $systemSubmenu = [];
        if ($isAuthenticated) {
            $systemSubmenu[] = [
                'id' => 'users',
                'name' => 'Usuários',
                'route' => 'system.users.index',
                'icon' => 'users'
            ];
            $systemSubmenu[] = [
                'id' => 'roles',
                'name' => 'Papéis e Permissões',
                'route' => 'system.roles.index',
                'icon' => 'shield'
            ];
            $systemSubmenu[] = [
                'id' => 'settings',
                'name' => 'Configurações',
                'route' => 'system.settings.index',
                'icon' => 'settings'
            ];
        }
        if (!empty($systemSubmenu)) {
            $menuItems[] = [
                'id' => 'sistema',
                'name' => 'Sistema',
                'icon' => 'cog',
                'submenu' => $systemSubmenu
            ];
        }

        return $menuItems;
    }

    /**
     * Retorna as permissões padrão do sistema
     */
    public static function getDefaultPermissions()
    {
        return [
            // Dashboard
            'dashboard.view' => 'Visualizar Dashboard',
            
            // Caixa/PDV
            'cash.view' => 'Visualizar Caixa',
            'cash.open' => 'Abrir Caixa',
            'cash.close' => 'Fechar Caixa',
            'cash.movements' => 'Movimentações do Caixa',
            
            // Vendas
            'sales.view' => 'Visualizar Vendas',
            'sales.create' => 'Criar Vendas',
            'sales.edit' => 'Editar Vendas',
            'sales.delete' => 'Excluir Vendas',
            
            // Métodos de Pagamento
            'payment_methods.view' => 'Visualizar Métodos de Pagamento',
            'payment_methods.create' => 'Criar Métodos de Pagamento',
            'payment_methods.edit' => 'Editar Métodos de Pagamento',
            'payment_methods.delete' => 'Excluir Métodos de Pagamento',
            
            // Categorias
            'categories.view' => 'Visualizar Categorias',
            'categories.create' => 'Criar Categorias',
            'categories.edit' => 'Editar Categorias',
            'categories.delete' => 'Excluir Categorias',
            
            // Produtos
            'products.view' => 'Visualizar Produtos',
            'products.create' => 'Criar Produtos',
            'products.edit' => 'Editar Produtos',
            'products.delete' => 'Excluir Produtos',
            
            // Ingredientes
            'ingredients.view' => 'Visualizar Ingredientes',
            'ingredients.create' => 'Criar Ingredientes',
            'ingredients.edit' => 'Editar Ingredientes',
            'ingredients.delete' => 'Excluir Ingredientes',
            
            // Fornecedores
            'suppliers.view' => 'Visualizar Fornecedores',
            'suppliers.create' => 'Criar Fornecedores',
            'suppliers.edit' => 'Editar Fornecedores',
            'suppliers.delete' => 'Excluir Fornecedores',
            
            // Estoque
            'stock.view' => 'Visualizar Estoque',
            'stock.movements' => 'Movimentações de Estoque',
            'stock.adjustments' => 'Ajustes de Estoque',
            
            // Relatórios
            'reports.sales' => 'Relatórios de Vendas',
            'reports.movements' => 'Relatórios de Movimentação',
            'reports.stock' => 'Relatórios de Estoque',
            
            // Usuários
            'users.view' => 'Visualizar Usuários',
            'users.create' => 'Criar Usuários',
            'users.edit' => 'Editar Usuários',
            'users.delete' => 'Excluir Usuários',
            
            // Papéis e Permissões
            'roles.view' => 'Visualizar Papéis',
            'roles.create' => 'Criar Papéis',
            'roles.edit' => 'Editar Papéis',
            'roles.delete' => 'Excluir Papéis',
            
            // Configurações
            'settings.view' => 'Visualizar Configurações',
            'settings.edit' => 'Editar Configurações',
        ];
    }
}