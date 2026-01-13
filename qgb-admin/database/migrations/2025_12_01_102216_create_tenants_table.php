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
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name', 64);
            $table->string('code', 64)->unique()->comment('租户编码，可用于子域名、路由前缀');
            $table->string('domain', 128)->comment('租户域名');
            $table->string('contact_name', 64)->comment('联系人姓名');
            $table->string('contact_email', 128)->comment('联系人邮箱');
            $table->string('contact_mobile', 32)->comment('联系人手机号');
            $table->string('address', 256)->comment('联系地址');
            $table->string('logo', 256)->nullable()->comment('租户logo');
            $table->string('database', 64)->comment('数据库名称');
            $table->tinyInteger('status')->default(1)->comment('状态，1=正常，0=禁用');
            $table->string('database_host', 64)->comment('数据库主机');
            $table->string('database_port', 16)->comment('数据库端口');
            $table->string('database_username', 64)->comment('数据库用户名');
            $table->string('database_password', 64)->comment('数据库密码');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
