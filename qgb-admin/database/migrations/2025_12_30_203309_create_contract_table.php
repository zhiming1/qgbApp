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
        Schema::create('contracts', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->unsignedBigInteger('tender_document_id')->index();
            $table->unsignedBigInteger('tender_award_id')->nullable()->index();

            $table->string('contract_no', 64)->comment('合同编号');
            $table->string('title', 255)->comment('合同标题');

            // 合同金额信息
            $table->decimal('contract_amount', 14, 2)->nullable()->comment('合同总金额');
            $table->string('currency', 8)->default('CNY');
            $table->decimal('tax_rate', 5, 2)->nullable()->comment('税率(%)');
            $table->decimal('tax_amount', 14, 2)->nullable()->comment('税额');
            $table->decimal('amount_excl_tax', 14, 2)->nullable()->comment('不含税金额');

            // 合同关键日期
            $table->date('sign_date')->nullable()->comment('签署日期');
            $table->date('effective_date')->nullable()->comment('生效日期');
            $table->date('expire_date')->nullable()->comment('到期日期');

            // 合同状态：draft/negotiating/approving/signing/signed/void
            $table->string('status', 24)->default('draft')->index();
            $table->unsignedInteger('current_version')->default(1)->comment('当前版本号');

            // 甲乙方主体（如你已有 customer/organization 表，可替换成外键）
            $table->string('party_a_name', 255)->nullable()->comment('甲方主体');
            $table->string('party_b_name', 255)->nullable()->comment('乙方主体(我方或子公司)');

            // 责任人
            $table->unsignedBigInteger('owner_user_id')->nullable()->index();
            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->unsignedBigInteger('updated_by')->nullable()->index();

            $table->text('remark')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreignId('tenant_id')->constrained('tenants');
            $table->foreignId('tender_document_id')->constrained('tender_documents');
            $table->foreignId('tender_award_id')->constrained('tender_awards');
            $table->unique(['tenant_id', 'contract_no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
