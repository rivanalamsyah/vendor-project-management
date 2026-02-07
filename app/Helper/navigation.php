<?php

if (!function_exists('getNavigationItems')) {
    function getNavigationItems()
    {
        $user = auth()->user();
        $items = [];

        if (!$user) {
            return $items;
        }

        // Common items for all authenticated users
        $items[] = [
            'title' => 'Dashboard',
            'url' => '/dashboard',
            'icon' => 'fas fa-tachometer-alt',
        ];

        // Role-based navigation
        switch ($user->role) {
            case 'super_admin':
                $items = array_merge($items, [
                    [
                        'title' => 'User Management',
                        'url' => '/users',
                        'icon' => 'fas fa-users',
                    ],
                    [
                        'title' => 'Project Management',
                        'url' => '/projects',
                        'icon' => 'fas fa-project-diagram',
                    ],
                    [
                        'title' => 'Vendor Management',
                        'url' => '/vendors',
                        'icon' => 'fas fa-handshake',
                    ],
                    [
                        'title' => 'Contract Management',
                        'url' => '/contracts',
                        'icon' => 'fas fa-file-contract',
                    ],
                    [
                        'title' => 'Invoice Management',
                        'url' => '/invoices',
                        'icon' => 'fas fa-file-invoice',
                    ],
                    [
                        'title' => 'Document Management',
                        'url' => '/documents',
                        'icon' => 'fas fa-folder-open',
                    ],
                    [
                        'title' => 'System Settings',
                        'url' => '/settings',
                        'icon' => 'fas fa-cog',
                    ],
                    [
                        'title' => 'Audit Logs',
                        'url' => '/audit-logs',
                        'icon' => 'fas fa-clipboard-list',
                    ],
                    [
                        'title' => 'Reports',
                        'url' => '/reports',
                        'icon' => 'fas fa-chart-bar',
                    ],
                ]);
                break;

            case 'project_manager':
                $items = array_merge($items, [
                    [
                        'title' => 'My Projects',
                        'url' => '/projects',
                        'icon' => 'fas fa-project-diagram',
                    ],
                    [
                        'title' => 'Vendor Assignment',
                        'url' => '/vendor-assignment',
                        'icon' => 'fas fa-user-plus',
                    ],
                    [
                        'title' => 'Project Milestones',
                        'url' => '/milestones',
                        'icon' => 'fas fa-flag',
                    ],
                    [
                        'title' => 'Project Documents',
                        'url' => '/project-documents',
                        'icon' => 'fas fa-folder-open',
                    ],
                    [
                        'title' => 'Reports',
                        'url' => '/project-reports',
                        'icon' => 'fas fa-chart-line',
                    ],
                ]);
                break;

            case 'procurement':
                $items = array_merge($items, [
                    [
                        'title' => 'Vendor Directory',
                        'url' => '/vendors',
                        'icon' => 'fas fa-users',
                    ],
                    [
                        'title' => 'Contract Management',
                        'url' => '/contracts',
                        'icon' => 'fas fa-file-contract',
                    ],
                    [
                        'title' => 'Vendor Selection',
                        'url' => '/vendor-selection',
                        'icon' => 'fas fa-search',
                    ],
                    [
                        'title' => 'Contract Documents',
                        'url' => '/contract-documents',
                        'icon' => 'fas fa-folder-open',
                    ],
                    [
                        'title' => 'Procurement Reports',
                        'url' => '/procurement-reports',
                        'icon' => 'fas fa-chart-bar',
                    ],
                ]);
                break;

            case 'finance':
                $items = array_merge($items, [
                    [
                        'title' => 'Invoice Management',
                        'url' => '/invoices',
                        'icon' => 'fas fa-file-invoice',
                    ],
                    [
                        'title' => 'Payment Processing',
                        'url' => '/payments',
                        'icon' => 'fas fa-money-check',
                    ],
                    [
                        'title' => 'Financial Reports',
                        'url' => '/financial-reports',
                        'icon' => 'fas fa-chart-pie',
                    ],
                    [
                        'title' => 'Budget Management',
                        'url' => '/budgets',
                        'icon' => 'fas fa-wallet',
                    ],
                ]);
                break;

            case 'vendor':
                $items = array_merge($items, [
                    [
                        'title' => 'My Contracts',
                        'url' => '/my-contracts',
                        'icon' => 'fas fa-file-contract',
                    ],
                    [
                        'title' => 'Assigned Projects',
                        'url' => '/my-projects',
                        'icon' => 'fas fa-project-diagram',
                    ],
                    [
                        'title' => 'Invoice Submission',
                        'url' => '/my-invoices',
                        'icon' => 'fas fa-file-invoice',
                    ],
                    [
                        'title' => 'Document Upload',
                        'url' => '/my-documents',
                        'icon' => 'fas fa-upload',
                    ],
                    [
                        'title' => 'Payment History',
                        'url' => '/payment-history',
                        'icon' => 'fas fa-history',
                    ],
                ]);
                break;

            case 'auditor':
                $items = array_merge($items, [
                    [
                        'title' => 'System Audit',
                        'url' => '/audit',
                        'icon' => 'fas fa-clipboard-check',
                    ],
                    [
                        'title' => 'Activity Logs',
                        'url' => '/activity-logs',
                        'icon' => 'fas fa-list-alt',
                    ],
                    [
                        'title' => 'Compliance Reports',
                        'url' => '/compliance-reports',
                        'icon' => 'fas fa-file-alt',
                    ],
                    [
                        'title' => 'Performance Metrics',
                        'url' => '/performance-metrics',
                        'icon' => 'fas fa-chart-line',
                    ],
                ]);
                break;
        }

        // Add logout item for all authenticated users
        $items[] = [
            'title' => 'Logout',
            'url' => '/logout',
            'icon' => 'fas fa-sign-out-alt',
        ];

        return $items;
    }
}

if (!function_exists('getCurrentPageTitle')) {
    function getCurrentPageTitle()
    {
        $user = auth()->user();
        if (!$user) {
            return 'Welcome';
        }

        $currentPath = request()->path();
        
        // Extract the main path segment
        $pathSegments = explode('/', $currentPath);
        $mainPath = $pathSegments[0] ?? 'dashboard';

        switch ($mainPath) {
            case 'dashboard':
                return 'Dashboard';
            case 'projects':
                return 'Projects';
            case 'vendors':
                return 'Vendors';
            case 'contracts':
                return 'Contracts';
            case 'invoices':
                return 'Invoices';
            case 'users':
                return 'User Management';
            case 'settings':
                return 'Settings';
            case 'audit':
                return 'System Audit';
            case 'reports':
                return 'Reports';
            case 'documents':
                return 'Documents';
            default:
                return ucfirst($mainPath);
        }
    }
}