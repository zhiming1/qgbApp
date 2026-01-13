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

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->comment('租户ID');
            $table->string('name')->comment('客户名称');
            $table->string('industry')->comment('客户行业');
            $table->string('status')->comment('客户状态');
            $table->integer('owner_id')->comment('客户负责人');
            $table->string('stage')->comment('阶段状态');
            $table->decimal('budget', 10, 2)->comment('客户预算');

            $table->foreignId('tenant_id')->constrained('tenants');
            $table->foreignId('owner_id')->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->comment('客户表');
        });

        Schema::create('customer_banks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->comment('租户ID');
            $table->integer('customer_id')->comment('客户id');
            $table->string('bank')->comment('开户银行');
            $table->string('account')->comment('开户银行账号');
            $table->string('address')->comment('开户银行地址');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained('tenants');
            $table->timestamps();

            $table->comment('客户开户行表');
        });

        Schema::create('customer_invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->comment('租户ID');
            $table->integer('customer_id')->comment('客户id');
            $table->string('company')->comment('公司主体');
            $table->string('tin')->comment('发票税号');
            $table->string('number')->comment('企业账号');
            $table->string('address')->comment('发票地址');
            $table->string('mobile')->comment('联系电话');
            $table->string('bank')->comment('开户行');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained('tenants');

            $table->timestamps();

            $table->comment('客户开票主体表');
        });

        Schema::create('customer_contacts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->comment('租户ID');
            $table->integer('customer_id')->comment('客户id');
            $table->string('name')->comment('联系人名称');
            $table->string('position')->comment('联系人职务');
            $table->string('email')->comment('联系人邮箱');
            $table->string('phone')->comment('联系人手机号');
            $table->boolean('is_primary')->comment('是否主要联系人');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained('tenants');
            $table->timestamps();

            $table->comment('客户联系人表');
        });

        Schema::create('customer_leads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->comment('租户ID');
            $table->integer('customer_id')->comment('客户id');
            $table->integer('owner_id')->comment('记录人');
            $table->string('title')->comment('会谈标题');
            $table->string('form')->comment('会谈形式');
            $table->string('source')->comment('来源');
            $table->string('direction')->comment('需求方向');
            $table->string('target')->comment('客户目标');
            $table->string('stage')->comment('会谈阶段');
            $table->decimal('budget_min', 18, 2)->nullable()->comment('预算最小值');
            $table->decimal('budget_max', 18, 2)->nullable()->comment('预算最大值');
            $table->text('content')->comment('会谈内容');
            $table->string('result')->comment('会谈结果');

            $table->foreignId('owner_id')->constrained('users');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained('tenants');
            $table->timestamps();
            $table->softDeletes();

            $table->comment('客户会谈记录表');
        });
 
        Schema::create('tender_documents', function (Blueprint $table) {
            $table->bigIncrements('id');

            // 若你有多租户/组织体系，建议保留
            $table->unsignedBigInteger('tenant_id')->nullable()->comment('租户ID');

            // 关联业务对象（如项目/商机/客户），按你系统情况调整
            $table->unsignedBigInteger('project_id')->nullable()->comment('项目ID');
            $table->unsignedBigInteger('customer_id')->nullable()->comment('客户ID');

            // 标书基础信息
            $table->string('code', 64)->comment('标书编号');
            $table->string('title', 255)->comment('标书标题');
            $table->string('tenderer', 255)->nullable()->comment('招标方/甲方');
            $table->string('agency', 255)->nullable()->comment('招标代理机构');

            // 时间节点
            $table->dateTime('announcement_at')->nullable()->comment('公告时间');
            $table->dateTime('sale_start_at')->nullable()->comment('售标开始时间');
            $table->dateTime('sale_end_at')->nullable()->comment('售标结束时间');
            $table->dateTime('deadline_at')->nullable()->comment('投标截止时间');
            $table->dateTime('open_at')->nullable()->comment('开标时间');

            // 金额/保证金（用 decimal，避免 float 精度问题）
            $table->decimal('budget_amount', 14, 2)->nullable()->comment('预算金额');
            $table->decimal('deposit_amount', 14, 2)->nullable()->comment('保证金金额');

            // 地点/联系方式
            $table->string('open_place', 255)->nullable()->comment('开标地点');
            $table->string('contact_name', 64)->nullable()->comment('联系人');
            $table->string('contact_phone', 64)->nullable()->comment('联系电话');
            $table->string('contact_email', 128)->nullable()->comment('联系邮箱');

            // 标书状态（推荐用 tinyint + 常量/Enum 管理）
            $table->unsignedTinyInteger('status')->default(0)->comment('状态：0草稿 1准备中 2已提交 3中标 4未中标 5作废');

            // 版本与补遗
            $table->unsignedInteger('version')->default(1)->comment('标书版本号');
            $table->json('addenda')->nullable()->comment('补遗/澄清记录(JSON)');

            // 附件（可存你文件系统路径/对象存储 key）
            $table->json('attachments')->nullable()->comment('附件列表(JSON)：文件key/名称/大小等');

            // 备注
            $table->text('remark')->nullable()->comment('备注');

            // 责任人
            $table->unsignedBigInteger('created_by')->nullable()->comment('创建人');
            $table->unsignedBigInteger('updated_by')->nullable()->comment('更新人');

            $table->timestamps();
            $table->softDeletes();

            $table->foreignId('tenant_id')->constrained('tenants');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');

            // 索引/唯一约束：按租户维度避免编号冲突
            $table->index(['tenant_id', 'status']);
            $table->unique(['tenant_id', 'code']);

            $table->index('project_id');
            $table->index('customer_id');
            $table->index('deadline_at');

            $table->comment('客户标书记录');
        });
        Schema::create('tender_scorecards', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->unsignedBigInteger('tender_document_id')->index();

            $table->unsignedSmallInteger('total_score')->default(0)->comment('0-100');
            $table->string('priority', 8)->default('P3')->comment('P0/P1/P2/P3');

            // 分维度汇总（便于看板展示）
            $table->unsignedTinyInteger('score_winability')->default(0); // 0-35
            $table->unsignedTinyInteger('score_value')->default(0);      // 0-25
            $table->unsignedTinyInteger('score_fit')->default(0);        // 0-20
            $table->unsignedTinyInteger('score_urgency')->default(0);    // 0-10
            $table->unsignedTinyInteger('score_risk')->default(0);       // 0-10

            $table->unsignedBigInteger('scored_by')->nullable()->index();
            $table->dateTime('scored_at')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->foreignId('tenant_id')->constrained('tenants');
            $table->foreignId('tender_document_id')->constrained('tender_documents');

            $table->unique(['tenant_id', 'tender_document_id']);

            $table->comment('客户标书评分记录');
        });

        Schema::create('tender_score_items', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('scorecard_id')->index();

            $table->string('category', 32)->comment('winability/value/fit/urgency/risk');
            $table->string('item_code', 32)->comment('A1/A2...E3');
            $table->string('item_name', 128);
            $table->unsignedTinyInteger('max_score')->default(0);
            $table->unsignedTinyInteger('score')->default(0);
            $table->text('evidence')->nullable()->comment('评分依据/证据');
            $table->unsignedBigInteger('owner_user_id')->nullable()->index();

            $table->timestamps();

            $table->unique(['scorecard_id', 'item_code']);
            $table->comment('客户标书评分项记录');
        });

        Schema::create('tender_tasks', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->unsignedBigInteger('tender_document_id')->index();

            $table->string('stage', 8)->comment('S0-S6');
            $table->string('title', 255);
            $table->unsignedTinyInteger('stage_weight')->default(0)->comment('用于同分排序');
            $table->dateTime('due_at')->nullable()->index();

            $table->string('status', 16)->default('todo')->comment('todo/doing/done/blocked');
            $table->unsignedBigInteger('owner_user_id')->nullable()->index();

            // 关键：排序键，越大越优先
            $table->integer('sort_key')->default(0)->index();

            $table->text('remark')->nullable();

            $table->timestamps();

            $table->foreignId('tenant_id')->constrained('tenants');
            $table->foreignId('tender_document_id')->constrained('tender_documents');
            $table->unique(['tenant_id', 'tender_document_id', 'stage']);

            $table->comment('客户标书任务记录');
        });


        Schema::create('tender_task_users', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->unsignedBigInteger('tender_task_id')->index();
            $table->unsignedBigInteger('user_id')->index();

            $table->timestamps();

            $table->foreignId('tenant_id')->constrained('tenants');
            $table->foreignId('tender_task_id')->constrained('tender_tasks');
            $table->foreignId('user_id')->constrained('users');

            $table->comment('客户标书任务用户关系表');
        });

        Schema::create('tender_awards', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->unsignedBigInteger('tender_document_id')->index();

            $table->string('award_notice_no', 64)->nullable()->comment('中标通知书编号');
            $table->date('award_date')->nullable()->comment('中标日期');
            $table->decimal('award_amount', 14, 2)->nullable()->comment('中标金额');

            $table->string('currency', 8)->default('CNY')->comment('币种');
            $table->string('party_a_name', 255)->nullable()->comment('甲方/招标方名称');
            $table->string('agency_name', 255)->nullable()->comment('代理机构名称');

            $table->json('attachments')->nullable()->comment('中标通知书附件(JSON)');
            $table->text('remark')->nullable();

            $table->timestamps();

            $table->unique(['tenant_id', 'tender_document_id']);

            $table->foreignId('tenant_id')->constrained('tenants');
            $table->foreignId('tender_document_id')->constrained('tender_documents');
            $table->comment('客户标书中标记录');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tender_task_users');
        Schema::dropIfExists('tender_tasks');
        Schema::dropIfExists('tender_score_items');
        Schema::dropIfExists('tender_scorecards');
        Schema::dropIfExists('tender_documents');
        Schema::dropIfExists('customer_leads');
        Schema::dropIfExists('customer_banks');
        Schema::dropIfExists('customer_invoices');
        Schema::dropIfExists('customer_contacts');
        Schema::dropIfExists('customers');
    }
};
