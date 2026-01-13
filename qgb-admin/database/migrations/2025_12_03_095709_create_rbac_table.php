<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        /**
         * 部门表：department
         */
        Schema::create('departments', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id')->index();
            $table->unsignedBigInteger('parent_id')->nullable()->default(0);
            $table->string('name', 128);
            $table->string('code', 64)->nullable()->comment('部门编码 (可选)');

            $table->integer('sort')->default(0);

            $table->timestamps();

            $table->foreign('tenant_id')
                ->references('id')->on('tenants')
                ->cascadeOnDelete();

            // $table->foreign('parent_id')
            //     ->references('id')->on('departments')
            //     ->nullOnDelete();
        });

        /**
         * Users
         */
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 64)->unique();
            $table->string('mobile', 32);
            $table->string('password');
            $table->unsignedTinyInteger('user_type')->default(1); // 1: 普通用户, 2: 租户管理员, 9: 平台管理员
            $table->string('nickname', 64)->nullable();
            $table->string('email', 128)->nullable();
            $table->tinyInteger('status')->default(1)->comment('状态，1=正常，0=禁用');
            $table->unsignedBigInteger('department_id')->nullable()->index();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->boolean('is_super')->default(false); // 是否是平台管理员

            $table->timestamps();

            $table->foreign('department_id')->references('id')->on('departments');
            $table->foreign('tenant_id')->references('id')->on('tenants');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('mobile')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        /**
         * 职位表：positions
         */
        Schema::create('positions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id')->index();
            $table->unsignedBigInteger('department_id')->nullable()->index();

            $table->string('name', 128)->comment('职位名称, 如 研发工程师、部门经理');
            $table->string('code', 64)->nullable()->comment('职位编码 (可选)');
            $table->string('level', 32)->nullable()->comment('职级，如 P6, T3, 12级');

            $table->integer('sort')->default(0);
            $table->tinyInteger('status')->default(1);

            $table->timestamps();

            $table->foreign('tenant_id')
                ->references('id')->on('tenants')
                ->cascadeOnDelete();

            $table->foreign('department_id')
                ->references('id')->on('departments')
                ->nullOnDelete();
        });

        /**
         * 用户职位关联表：user_positions
         */
        Schema::create('user_positions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->index();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('position_id');
            $table->timestamps();

            $table->unique(['user_id', 'position_id']);

            $table->foreign('tenant_id')
                ->references('id')->on('tenants')
                ->cascadeOnDelete();

            $table->foreign('user_id')
                ->references('id')->on('users')
                ->cascadeOnDelete();

            $table->foreign('position_id')
                ->references('id')->on('positions')
                ->cascadeOnDelete();
        });

        /**
         * 角色分组表：role_groups
         */
        Schema::create('role_groups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->index();
            $table->string('name', 128);
            $table->string('label', 128);
            $table->unsignedInteger('level')->nullable()->comment('角色等级 1管理员, 2租户管理员, 3普通用户');
            $table->integer('sort')->default(0);
            $table->timestamps();

            $table->foreign('tenant_id')
                ->references('id')->on('tenants')
                ->cascadeOnDelete();
        });

        /**
         * 角色表：roles
         */
        Schema::create('roles', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id')->index();
            $table->unsignedBigInteger('group_id')->nullable();

            $table->string('name', 64)->comment('系统内部标识，如 admin, editor');
            $table->string('label', 64)->comment('展示名称，如 超级管理员');

            // 数据权限范围
            $table->string('data_scope', 32)
                ->default('all')
                ->comment('self=仅自己,dept=本部门,dept_and_child=本部门及下级,all=全部, tenant=租户, tenant_and_child=租户及下级');

            $table->tinyInteger('status')->default(1)->comment('状态，1=正常，0=禁用');

            $table->timestamps();

            $table->unique(['tenant_id', 'name']);

            $table->foreign('tenant_id')
                ->references('id')->on('tenants')
                ->cascadeOnDelete();

            $table->foreign('group_id')
                ->references('id')->on('role_groups')
                ->nullOnDelete();
        });

        /**
         * 权限分组表：permission_groups
         */
        Schema::create('permission_groups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->index();
            $table->string('code', 64)->comment('分组编码');
            $table->string('name', 128)->comment('分组名称');
            $table->integer('sort')->default(0);
            $table->timestamps();

            $table->foreign('tenant_id')
                ->references('id')->on('tenants')
                ->cascadeOnDelete();
        });

        /**
         * 权限表：permissions
         * 用于抽象出最小粒度的权限点
         */
        Schema::create('permissions', function (Blueprint $table) {
                $table->id();

                $table->unsignedBigInteger('tenant_id')->index();
                $table->unsignedBigInteger('group_id')->nullable();
                $table->unsignedBigInteger('parent_id')->nullable()->comment('权限树父节点，可选');

                $table->string('name', 128)->comment('权限标识，如 user.create');
                $table->string('display_name', 128)->nullable()->comment('展示名称');

                $table->enum('type', ['menu', 'page', 'action', 'api', 'resource'])
                    ->default('page')
                    ->comment('menu=菜单, page=页面, action=按钮, api=接口, resource=资源级');

                // 对于 api/resource 权限，可以绑定路由和方法
                $table->string('route', 255)->nullable();
                $table->string('method', 16)->nullable();

                $table->integer('sort')->default(0);
                $table->tinyInteger('status')->default(1);

                $table->timestamps();

                $table->unique(['tenant_id', 'name']);

                $table->foreign('tenant_id')
                    ->references('id')->on('tenants')
                    ->cascadeOnDelete();

                $table->foreign('group_id')
                    ->references('id')->on('permission_groups')
                    ->nullOnDelete();

                $table->foreign('parent_id')
                    ->references('id')->on('permissions')
                    ->nullOnDelete();
        });

        /**
         * 菜单表：menus
         * 左侧菜单 / 顶部菜单等导航结构，可自由配置
         */
        Schema::create('menus', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id')->index();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedBigInteger('permission_id')->nullable()->comment('绑定某个权限点，可为空');

            $table->string('title', 128);
            $table->string('icon', 32)->nullable();

            $table->string('path', 255)->nullable()->comment('前端路由或 URL');
            $table->string('component', 255)->nullable()->comment('前端组件标识(前端框架用)');

            $table->integer('sort')->default(0);
            $table->tinyInteger('visible')->default(1)->comment('是否可见，1=可见，0=不可见');

            $table->timestamps();

            $table->foreign('tenant_id')
                ->references('id')->on('tenants')
                ->cascadeOnDelete();

            $table->foreign('parent_id')
                ->references('id')->on('menus')
                ->nullOnDelete();

            $table->foreign('permission_id')
                ->references('id')->on('permissions')
                ->nullOnDelete();
        });

        /**
         * 用户-角色 关系表：user_role（多对多）
         */
        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('role_id');
            $table->timestamps();

            $table->unique(['user_id', 'role_id']);

            $table->foreign('user_id')
                ->references('id')->on('users')
                ->cascadeOnDelete();

            $table->foreign('role_id')
                ->references('id')->on('roles')
                ->cascadeOnDelete();
        });

        /**
         * 角色-权限 关系表：role_permission（多对多）
         */
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('role_id');
            $table->unsignedBigInteger('permission_id');
            $table->timestamps();

            $table->unique(['role_id', 'permission_id']);

            $table->foreign('role_id')
                ->references('id')->on('roles')
                ->cascadeOnDelete();

            $table->foreign('permission_id')
                ->references('id')->on('permissions')
                ->cascadeOnDelete();
        });

        /**
         * 角色-菜单 关系表：role_menu（可选）
         * 如果你希望某些菜单直接按角色控制（而不仅仅通过 permission）
         */
        Schema::create('role_menus', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('role_id');
            $table->unsignedBigInteger('menu_id');
            $table->timestamps();

            $table->unique(['role_id', 'menu_id']);

            $table->foreign('role_id')
                ->references('id')->on('roles')
                ->cascadeOnDelete();

            $table->foreign('menu_id')
                ->references('id')->on('menus')
                ->cascadeOnDelete();
        });

        /**
         * 操作日志表：operation_logs（可选，但企业环境很常见）
         */
        Schema::create('operation_logs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();

            $table->string('action', 128)->comment('操作类型，如 create_user, update_order');
            $table->string('table_name', 128)->nullable();
            $table->unsignedBigInteger('record_id')->nullable()->comment('操作的数据主键ID');

            $table->text('request_path')->nullable();
            $table->string('ip', 64)->nullable();
            $table->text('user_agent')->nullable();
            $table->json('params')->nullable()->comment('请求参数快照');
            $table->json('changes')->nullable()->comment('变更内容快照');

            $table->timestamps();

            $table->foreign('tenant_id')
                ->references('id')->on('tenants')
                ->nullOnDelete();

            $table->foreign('user_id')
                ->references('id')->on('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
        Schema::dropIfExists('users');
        Schema::dropIfExists('positions');
        Schema::dropIfExists('user_position');
        Schema::dropIfExists('role_groups'); 
        Schema::dropIfExists('roles');
        Schema::dropIfExists('permission_groups');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('menus');
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('role_menus');
        Schema::dropIfExists('operation_logs');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
