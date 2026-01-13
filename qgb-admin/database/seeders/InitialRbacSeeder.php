<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Tenant;
use App\Models\Department;
use App\Models\Position;
use App\Models\Role;
use App\Models\Permission;
use App\Models\PermissionGroup;
use App\Models\Menu;
use App\Models\RoleGroup;
use Illuminate\Support\Str;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;


class InitialRbacSeeder extends Seeder
{
    use WithoutModelEvents;

    protected ?Department $rootDepartment = null;
    public function run(): void
    {
        /***************************************
         * 1. 创建超级管理员（平台级，不属于任何租户）
         ***************************************/
        $superAdmin = User::create([
            'name'       => 'admin',
            'password'       => Hash::make('admin123'),
            'nickname'       => '系统超级管理员',
            'email'          => 'admin@qgb.com',
            'mobile'         => '18800000000',
            'user_type'      => 9, // 平台管理员
            'is_super' => true,
            'tenant_id'      => null,
            'status'         => 1,
        ]);

        /***************************************
         * 2. 初始化一个租户
         ***************************************/
        $tenant = Tenant::create([
            'name' => '头条易',
            'code' => 'TTY001',
            'domain' => 'toutiaoeasy.cn',
            'contact_name' => '默认联系人',
            'contact_email' => 'contact@qgb.com',
            'contact_mobile' => '18800000000',
            'address' => '默认地址',
            'logo' => 'default-logo.png',
            'database' => 'default_db',
            'status' => 1,
            'database_host' => '127.0.0.1',
            'database_port' => '3306',
            'database_username' => 'root',
            'database_password' => 'root',
        ]);

        /***************************************
         * 3. 租户部门
         ***************************************/
        $structure = [
            [
                'code' => '10010',
                'name' => '董事会',
                'positions' => [
                    ['name' => '董事长', 'code' => '001', 'level' => 'T8'],
                    ['name' => '董事会秘书', 'code' => '002', 'level' => 'T6'],
                ],
                'children' => [
                    [
                        'code' => '1001001',
                        'name' => 'CEO',
                        'positions' => [
                            ['name' => 'CEO', 'code' => '003', 'level' => 'T7'],
                            ['name' => 'CEO助理', 'code' => '004', 'level' => 'T4'],
                        ],
                        'children' => [
                            [
                                'code' => '100100101',
                                'name' => 'COO（运营执行中心）',
                                'positions' => [
                                    ['name' => 'COO', 'code' => '005', 'level' => 'T6'],
                                ],
                                'children' => [
                                    ['code' => '10010010101', 'name' => '策略中心', 'positions' => [
                                        ['name' => '策略经理', 'code' => '006', 'level' => 'T5'],
                                        ['name' => '策略助理', 'code' => '007', 'level' => 'T4']
                                    ]],
                                    ['code' => '10010010102', 'name' => '创意中心', 'positions' => [
                                        ['name' => '创意经理', 'code' => '007', 'level' => 'T5'],
                                        ['name' => '创意助理', 'code' => '008', 'level' => 'T4']
                                    ]],
                                    ['code' => '10010010103', 'name' => '内容策划中心', 'positions' => [
                                        ['name' => '内容策划经理', 'code' => '008', 'level' => 'T5'],
                                        ['name' => '内容策划助理', 'code' => '009', 'level' => 'T4']
                                    ]],
                                    ['code' => '10010010104', 'name' => 'AM客户部', 'positions' => [
                                        ['name' => 'AM客户经理', 'code' => '009', 'level' => 'T5'], 
                                        ['name' => 'AM客户助理', 'code' => '010', 'level' => 'T4']
                                    ]],
                                    ['code' => '10010010105', 'name' => 'AE执行部', 'positions' => [['name' => 'AE执行经理', 'code' => '010', 'level' => 'T5'], ['name' => 'AE执行助理', 'code' => '011', 'level' => 'T4']]],
                                    ['code' => '10010010106', 'name' => 'PMO项目管理办公室', 'positions' => [['name' => 'PMO项目管理经理', 'code' => '011', 'level' => 'T5'], ['name' => 'PMO项目管理助理', 'code' => '012', 'level' => 'T4']]],
                                    [
                                        'code' => '10010010107',
                                        'name' => '内容制作中台',
                                        'positions' => [['name' => '内容制作经理', 'code' => '012', 'level' => 'T5']],
                                        'children' => [
                                            ['code' => '1001001010701', 'name' => '导演部', 'positions' => [['name' => '导演', 'code' => '013', 'level' => 'T5']]],
                                            ['code' => '1001001010702', 'name' => '摄影部', 'positions' => [['name' => '摄影经理', 'code' => '014', 'level' => 'T5']]],
                                            ['code' => '1001001010703', 'name' => '剪辑部', 'positions' => [['name' => '剪辑经理', 'code' => '015', 'level' => 'T5']]],
                                            ['code' => '1001001010704', 'name' => '设计部', 'positions' => [['name' => '设计经理', 'code' => '016', 'level' => 'T5']]],
                                        ],
                                    ],
                                    ['code' => '10010010108', 'name' => '代运营事业部', 'positions' => [['name' => '代运营经理', 'code' => '017', 'level' => 'T5']]],
                                    ['code' => '10010010109', 'name' => '电商直播事业部', 'positions' => [['name' => '电商直播经理', 'code' => '018', 'level' => 'T5']]],
                                    ['code' => '10010010110', 'name' => '投放事业部', 'positions' => [['name' => '投放经理', 'code' => '019', 'level' => 'T5']]],
                                    ['code' => '10010010111', 'name' => '媒介中心', 'positions' => [['name' => '媒介中心经理', 'code' => '020', 'level' => 'T5']]],
                                ],
                            ],

                            [
                                'code' => '100100102',
                                'name' => 'CBO（商务中心）',
                                'positions' => [
                                    ['name' => 'CBO', 'code' => '021', 'level' => 'T6'],
                                ],
                                'children' => [
                                    ['code' => '10010010201', 'name' => 'BD销售部', 'positions' => [['name' => 'BD销售经理', 'code' => '022', 'level' => 'T5']]],
                                    ['code' => '10010010202', 'name' => '商务报价部', 'positions' => [['name' => '商务报价经理', 'code' => '023', 'level' => 'T5']]],
                                    ['code' => '10010010203', 'name' => '招投标中心', 'positions' => [['name' => '招投标经理', 'code' => '024', 'level' => 'T5']]],
                                    ['code' => '10010010204', 'name' => '合同法务部', 'positions' => [['name' => '合同法务经理', 'code' => '025', 'level' => 'T5']]],
                                ],
                            ],

                            [
                                'code' => '100100103',
                                'name' => 'CMO（市场品牌中心）',
                                'positions' => [
                                    ['name' => 'CMO', 'code' => '026', 'level' => 'T6'],
                                ],
                                'children' => [
                                    ['code' => '10010010301', 'name' => '品牌部', 'positions' => [['name' => '品牌经理', 'code' => '027', 'level' => 'T5']]],
                                    ['code' => '10010010302', 'name' => '市场公关部', 'positions' => [['name' => '市场公关经理', 'code' => '028', 'level' => 'T5']]],
                                    ['code' => '10010010303', 'name' => '内容传播部', 'positions' => [['name' => '内容传播经理', 'code' => '029', 'level' => 'T5']]],
                                ],
                            ],

                            [
                                'code' => '100100104',
                                'name' => 'CFO（财务与法务）',
                                'positions' => [
                                    ['name' => 'CFO', 'code' => '030', 'level' => 'T6'],
                                ],
                                'children' => [
                                    ['code' => '10010010401', 'name' => '财务部', 'positions' => [['name' => '财务部经理', 'code' => '031', 'level' => 'T5']]],
                                    ['code' => '10010010402', 'name' => '法务部', 'positions' => [['name' => '法务部经理', 'code' => '032', 'level' => 'T5']]],
                                    ['code' => '10010010403', 'name' => '风控与审计', 'positions' => [['name' => '风控与审计经理', 'code' => '033', 'level' => 'T5']]],
                                ],
                            ],

                            [
                                'code' => '100100105',
                                'name' => 'CTO（技术与数据中台）',
                                'positions' => [
                                    ['name' => 'CTO', 'code' => '034', 'level' => 'T6'],
                                ],
                                'children' => [
                                    ['code' => '10010010501', 'name' => '技术中台', 'positions' => [['name' => '技术中台经理', 'code' => '035', 'level' => 'T5']]],
                                    ['code' => '10010010502', 'name' => '数据中台', 'positions' => [['name' => '数据中台经理', 'code' => '036', 'level' => 'T5']]],
                                    ['code' => '10010010503', 'name' => '系统开发组', 'positions' => [['name' => '系统开发组经理', 'code' => '037', 'level' => 'T5']]],
                                ],
                            ],

                            [
                                'code' => '100100106',
                                'name' => 'HRD（人力资源中心）',
                                'positions' => [
                                    ['name' => 'HRD', 'code' => '038', 'level' => 'T6'],
                                ],
                                'children' => [
                                    ['code' => '10010010601', 'name' => '招聘组', 'positions' => [['name' => '招聘组经理', 'code' => '039', 'level' => 'T5']]],
                                    ['code' => '10010010602', 'name' => '绩效与培训组', 'positions' => [['name' => '绩效与培训组经理', 'code' => '040', 'level' => 'T5']]],
                                    ['code' => '10010010603', 'name' => 'HRBP体系', 'positions' => [['name' => 'HRBP体系经理', 'code' => '041', 'level' => 'T5']]],
                                ],
                            ],

                            [
                                'code' => '100100107',
                                'name' => '行政中心',
                                'children' => [
                                    ['code' => '10010010701', 'name' => '行政管理', 'positions' => [['name' => '行政管理经理', 'code' => '042', 'level' => 'T5']]],
                                    ['code' => '10010010702', 'name' => 'IT支持', 'positions' => [['name' => 'IT支持经理', 'code' => '043', 'level' => 'T5']]],
                                    ['code' => '10010010703', 'name' => '企业文化组', 'positions' => [['name' => '企业文化组经理', 'code' => '044', 'level' => 'T5']]],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $this->createDepartmentTree($tenant->id, $structure);
        
        /***************************************
         * 5. 创建租户管理员账号
         ***************************************/
        $tenantAdmin = User::create([
            'name'   => 'tty_admin',
            'password'   => Hash::make('admin123'),
            'nickname'   => '头条易管理员',
            'email'      => 'tty_admin@toutiaoeasy.cn',
            'mobile'     => '18811112222',
            'tenant_id'  => $tenant->id,
            'department_id' => $this->rootDepartment->id,
            'status'     => 1,
        ]);

        /***************************************
         * 6. 权限点
         ***************************************/
        $permissionGroups = [
            ['code' => 'tenant', 'name' => '租户管理',
                'children' => [
                    ['name' => 'tenant.manage',  'action' => 'menu',  'display_name' => '租户管理'],
                    ['name' => 'tenant.view',    'action' => 'action',  'display_name' => '租户查看'],
                    ['name' => 'tenant.create',  'action' => 'action',  'display_name' => '租户创建'],
                    ['name' => 'tenant.edit',    'action' => 'action',  'display_name' => '租户编辑'],
                    ['name' => 'tenant.delete',  'action' => 'action',  'display_name' => '租户删除'],
                ]
            ],
            ['code' => 'user', 'name' => '用户管理',
                'children' => [
                    ['name' => 'user.manage',    'action' => 'menu',  'display_name' => '用户管理'],
                    ['name' => 'user.view',    'action' => 'action',  'display_name' => '用户查看'],
                    ['name' => 'user.create',  'action' => 'action',  'display_name' => '用户创建'],
                    ['name' => 'user.edit',    'action' => 'action',  'display_name' => '用户编辑'],
                    ['name' => 'user.delete',  'action' => 'action',  'display_name' => '用户删除'],
                ]
            ],
            ['code' => 'user.position', 'name' => '用户岗位',
                'children' => [
                    ['name' => 'user.position.manage',    'action' => 'menu',  'display_name' => '用户岗位管理'],
                    ['name' => 'user.position.view',    'action' => 'action',  'display_name' => '用户岗位查看'],
                    ['name' => 'user.position.create',  'action' => 'action',  'display_name' => '用户岗位创建'],
                    ['name' => 'user.position.edit',    'action' => 'action',  'display_name' => '用户岗位编辑'],
                    ['name' => 'user.position.delete',  'action' => 'action',  'display_name' => '用户岗位删除'],
                ]
            ],
            ['code' => 'user.role', 'name' => '用户角色',
                'children' => [
                    ['name' => 'user.role.manage',    'action' => 'menu',  'display_name' => '用户角色管理'],
                    ['name' => 'user.role.view',    'action' => 'action',  'display_name' => '用户角色查看'],
                    ['name' => 'user.role.create',  'action' => 'action',  'display_name' => '用户角色创建'],
                    ['name' => 'user.role.edit',    'action' => 'action',  'display_name' => '用户角色编辑'],
                    ['name' => 'user.role.delete',  'action' => 'action',  'display_name' => '用户角色删除'],
                ]
            ],
            ['code' => 'role', 'name' => '角色管理',
                'children' => [
                    ['name' => 'role.manage',    'action' => 'menu',  'display_name' => '角色管理'],
                    ['name' => 'role.view',    'action' => 'action',  'display_name' => '角色查看'],
                    ['name' => 'role.create',  'action' => 'action',  'display_name' => '角色创建'],
                    ['name' => 'role.edit',    'action' => 'action',  'display_name' => '角色编辑'],
                    ['name' => 'role.delete',  'action' => 'action',  'display_name' => '角色删除'],
                ]
            ],
            ['code' => 'role.group', 'name' => '角色分组',
                'children' => [
                    ['name' => 'role.group.manage',    'action' => 'menu',  'display_name' => '角色分组管理'],
                    ['name' => 'role.group.view',    'action' => 'action',  'display_name' => '角色分组查看'],
                    ['name' => 'role.group.create',  'action' => 'action',  'display_name' => '角色分组创建'],
                    ['name' => 'role.group.edit',    'action' => 'action',  'display_name' => '角色分组编辑'],
                    ['name' => 'role.group.delete',  'action' => 'action',  'display_name' => '角色分组删除'],
                ]
            ],
            ['code' => 'role.permission', 'name' => '角色权限',
                'children' => [
                    ['name' => 'role.permission.manage',    'action' => 'menu',  'display_name' => '角色权限管理'],
                    ['name' => 'role.permission.view',    'action' => 'action',  'display_name' => '角色权限查看'],
                    ['name' => 'role.permission.create',  'action' => 'action',  'display_name' => '角色权限创建'],
                    ['name' => 'role.permission.edit',    'action' => 'action',  'display_name' => '角色权限编辑'],
                    ['name' => 'role.permission.delete',  'action' => 'action',  'display_name' => '角色权限删除'],
                ]
            ],
            ['code' => 'role.menu', 'name' => '角色菜单',
                'children' => [
                    ['name' => 'role.menu.manage',    'action' => 'menu',  'display_name' => '角色菜单管理'],
                    ['name' => 'role.menu.view',    'action' => 'action',  'display_name' => '角色菜单查看'],
                    ['name' => 'role.menu.create',  'action' => 'action',  'display_name' => '角色菜单创建'],
                    ['name' => 'role.menu.edit',    'action' => 'action',  'display_name' => '角色菜单编辑'],
                    ['name' => 'role.menu.delete',  'action' => 'action',  'display_name' => '角色菜单删除'],
                ]
            ],
            ['code' => 'permission', 'name' => '权限管理',
                'children' => [
                    ['name' => 'permission.manage',    'action' => 'menu',  'display_name' => '权限管理'],
                    ['name' => 'permission.view',    'action' => 'action',  'display_name' => '权限查看'],
                    ['name' => 'permission.create',  'action' => 'action',  'display_name' => '权限创建'],
                    ['name' => 'permission.edit',    'action' => 'action',  'display_name' => '权限编辑'],
                    ['name' => 'permission.delete',  'action' => 'action',  'display_name' => '权限删除'],
                ]
            ],
            ['code' => 'permission.group', 'name' => '权限分组',
                'children' => [
                    ['name' => 'permission.group.manage',    'action' => 'menu',  'display_name' => '权限分组管理'],
                    ['name' => 'permission.group.view',    'action' => 'action',  'display_name' => '权限分组查看'],
                    ['name' => 'permission.group.create',  'action' => 'action',  'display_name' => '权限分组创建'],
                    ['name' => 'permission.group.edit',    'action' => 'action',  'display_name' => '权限分组编辑'],
                    ['name' => 'permission.group.delete',  'action' => 'action',  'display_name' => '权限分组删除'],
                ]
            ],
            ['code' => 'department', 'name' => '部门管理', 
                'children' => [
                    ['name' => 'department.manage',    'action' => 'menu',  'display_name' => '部门管理'],
                    ['name' => 'department.view',    'action' => 'action',  'display_name' => '部门查看'],
                    ['name' => 'department.create',  'action' => 'action',  'display_name' => '部门创建'],
                    ['name' => 'department.edit',    'action' => 'action',  'display_name' => '部门编辑'],
                    ['name' => 'department.delete',  'action' => 'action',  'display_name' => '部门删除'],
                ]
            ],
            ['code' => 'position', 'name' => '岗位管理', 
                'children' => [
                    ['name' => 'position.manage',    'action' => 'menu',  'display_name' => '岗位管理'],
                    ['name' => 'position.view',    'action' => 'action',  'display_name' => '岗位查看'],
                    ['name' => 'position.create',  'action' => 'action',  'display_name' => '岗位创建'],
                    ['name' => 'position.edit',    'action' => 'action',  'display_name' => '岗位编辑'],
                    ['name' => 'position.delete',  'action' => 'action',  'display_name' => '岗位删除'],
                ]
            ],
            ['code' => 'menu', 'name' => '菜单管理',
                'children' => [
                    ['name' => 'menu.manage',    'action' => 'menu',  'display_name' => '菜单管理'],
                    ['name' => 'menu.view',    'action' => 'action',  'display_name' => '菜单查看'],
                    ['name' => 'menu.create',  'action' => 'action',  'display_name' => '菜单创建'],
                    ['name' => 'menu.edit',    'action' => 'action',  'display_name' => '菜单编辑'],
                    ['name' => 'menu.delete',  'action' => 'action',  'display_name' => '菜单删除'],
                ]
            ],
        ];

        foreach ($permissionGroups as $group) {
            $permissionGroup = PermissionGroup::create([
                'tenant_id' => $tenant->id,
                'code' => $group['code'],
                'name' => $group['name'],
            ]);
            foreach ($group['children'] as $child) {
                Permission::create([
                    'tenant_id' => $tenant->id,
                    'group_id' => $permissionGroup->id,
                    'parent_id' => null,
                    'name' => $child['name'],
                    'display_name' => $child['display_name'],
                    'type' => $child['action'],
                    'route' => $child['name'],
                ]);
            }
        }

        $roleGroup = RoleGroup::create([
            'tenant_id' => $tenant->id,
            'name' => 'admin',
            'label' => '管理员角色组',
            'level' => 1,
            'sort' => 0,
        ]);

        RoleGroup::create([
            'tenant_id' => $tenant->id,
            'name' => 'tenant_admin',
            'label' => '租户管理员角色组',
            'level' => 2,
            'sort' => 0,
        ]);
        RoleGroup::create([
            'tenant_id' => $tenant->id,
            'name' => 'user',
            'label' => '普通用户角色组',
            'level' => 3,
            'sort' => 0,
        ]);

        /***************************************
         * 7. 创建角色
         ***************************************/
        $superRole = Role::create([
            'tenant_id'  => $tenant->id,
            'group_id'   => $roleGroup->id,
            'name'       => 'super_admin',
            'label'      => '租户超级管理员',
            'data_scope' => 'all',
            'status'     => 1,
        ]);

        // 超级管理员角色绑定全部权限
        // $superRole->permissions()->sync(Permission::where('tenant_id', $tenant->id)->pluck('id'));

        /***************************************
         * 8. 给租户管理员分配角色
         ***************************************/
        // $tenantAdmin->roles()->attach($superRole->id);

        /***************************************
         * 9. 初始化菜单（可绑定权限）
         ***************************************/
        $menuTenant = Menu::create([
            'tenant_id'   => $tenant->id,
            'parent_id'   => null,
            'title'       => '租户管理',
            'icon'        => 'heroicon-o-shield-check',
            'path'       => 'tenant.tenants',
            'permission_id' => Permission::where('name', 'tenant.manage')->value('id'),
            'sort'        => 1,
            'visible'     => 1,
        ]);

        $menuDepartment = Menu::create([
            'tenant_id'   => $tenant->id,
            'parent_id'   => null,
            'title'       => '部门管理',
            'icon'        => 'heroicon-o-shield-check',
            'path'       => 'tenant.departments',
            'permission_id' => Permission::where('name', 'department.manage')->value('id'),
            'sort'        => 2,
            'visible'     => 1,
        ]);
        
        $menuUser = Menu::create([
            'tenant_id'   => $tenant->id,
            'parent_id'   => null,
            'title'       => '用户管理',
            'icon'        => 'heroicon-o-users',
            'path'       => 'tenant.users',
            'permission_id' => Permission::where('name', 'user.manage')->value('id'),
            'sort'        => 3,
            'visible'     => 1,
        ]);


        $menuRole = Menu::create([
            'tenant_id'   => $tenant->id,
            'parent_id'   => null,
            'title'       => '角色管理',
            'icon'        => 'heroicon-o-shield-check',
            'path'       => 'tenant.roles',
            'permission_id' => Permission::where('name', 'role.manage')->value('id'),
            'sort'        => 4,
            'visible'     => 1,
        ]);

        $menuPermission = Menu::create([
            'tenant_id'   => $tenant->id,
            'parent_id'   => null,
            'title'       => '权限管理',
            'icon'        => 'heroicon-o-key',
            'path'       => 'tenant.permissions',
            'component'   => 'PermissionIndex',
            'permission_id' => Permission::where('name', 'permission.manage')->value('id'),
            'sort'        => 5,
            'visible'     => 1,
        ]);

        $menuPosition = Menu::create([
            'tenant_id'   => $tenant->id,
            'parent_id'   => null,
            'title'       => '岗位管理',
            'icon'        => 'heroicon-o-shield-check',
            'path'       => 'tenant.positions',
            'permission_id' => Permission::where('name', 'user.position.manage')->value('id'),
            'sort'        => 6,
            'visible'     => 1,
        ]);

        $menuRoleGroup = Menu::create([
            'tenant_id'   => $tenant->id,
            'parent_id'   => null,
            'title'       => '角色分组管理',
            'icon'        => 'heroicon-o-shield-check',
            'path'       => 'tenant.role_groups',
            'permission_id' => Permission::where('name', 'role.group.manage')->value('id'),
            'sort'        => 7,
            'visible'     => 1,
        ]);

        $menuPermissionGroup = Menu::create([
            'tenant_id'   => $tenant->id,
            'parent_id'   => null,
            'title'       => '权限分组管理',
            'icon'        => 'heroicon-o-shield-check',
            'path'       => 'tenant.permission_groups',
            'permission_id' => Permission::where('name', 'permission.group.manage')->value('id'),
            'sort'        => 8,
            'visible'     => 1,
        ]);



        $this->command->info("🌟 RBAC + Tenancy 初始化完成！");
        $this->command->info("超级管理员账号（平台级）：admin / admin123");
        $this->command->info("租户管理员（租户后台）：tenant_admin / admin123");
    }

    private function createDepartmentTree($tenantId, $tree, $parentId = 0)
    {
        foreach ($tree as $node) {

            $dept = Department::create([
                'tenant_id' => $tenantId,
                'code'      => $node['code'],
                'name'      => $node['name'],
                'parent_id' => $parentId,
            ]);

            // 记录第一个部门（用于职位绑定等逻辑）
            if ($this->rootDepartment === null) {
                $this->rootDepartment = $dept;
            }

            // 创建职位
            if (!empty($node['positions'])) {
                foreach ($node['positions'] as $p) {
                    Position::create([
                        'tenant_id'     => $tenantId,
                        'department_id' => $dept->id,
                        'code'          => $p['code'],
                        'name'          => $p['name'],
                        'level'         => $p['level'] ?? '',
                        'sort'          => $p['sort'] ?? 1,
                    ]);
                }
            }

            // 递归子部门
            if (!empty($node['children'])) {
                $this->createDepartmentTree($tenantId, $node['children'], $dept->id);
            }
        }
    }
}
