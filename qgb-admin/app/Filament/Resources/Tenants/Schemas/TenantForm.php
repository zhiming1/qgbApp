<?php

namespace App\Filament\Resources\Tenants\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components as Components;
use Filament\Forms\Components as FormsComponents;
use Filament\Forms\Forms;
use Illuminate\Support\Str;
use Overtrue\Pinyin\Pinyin;


class TenantForm
{

    /**
     *  $table->string('name', 64);
     *  $table->string('code', 64)->unique()->comment('租户编码，可用于子域名、路由前缀');
     *  $table->string('domain', 128)->comment('租户域名');
     *  $table->string('contact_name', 64)->comment('联系人姓名');
     *  $table->string('contact_email', 128)->comment('联系人邮箱');
     *  $table->string('contact_mobile', 32)->comment('联系人手机号');
     *  $table->string('address', 256)->comment('联系地址');
     *  $table->string('logo', 256)->nullable()->comment('租户logo');
     *  $table->string('database', 64)->comment('数据库名称');
     *  $table->tinyInteger('status')->default(1)->comment('状态，1=正常，0=禁用');
     *  $table->string('database_host', 64)->comment('数据库主机');
     *  $table->string('database_port', 16)->comment('数据库端口');
     *  $table->string('database_username', 64)->comment('数据库用户名');
     *  $table->string('database_password', 64)->comment('数据库密码');
     *
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\Section::make('基础信息')
                    ->schema([
                        FormsComponents\TextInput::make('name')
                            ->label('租户名称')
                            ->required()
                            ->maxLength(64)
                            ->reactive() // 监听变化，自动带出 domain、code
                            ->afterStateUpdated(function (Components\Utilities\Set $set, $state) {
                                if (blank($state)) {
                                    return;
                                }

                                $pinyin = app(Pinyin::class)->permalink($state, '');

                                $slug = Str::slug($pinyin, '-');
                                // 只有当 domain 为空时，才自动填充，避免覆盖手动输入
                                $set(
                                    'domain',
                                    fn($old) =>
                                    blank($old) ? $slug . '.admin.test' : $old
                                );

                                // 只有当 code 为空时，简单根据名称生成一个前缀版
                                $set(
                                    'code',
                                    fn($old) =>
                                    blank($old)
                                        ? 'TA' . Str::padLeft(random_int(1, 9999), 4, '0')
                                        : $old
                                );
                            }),

                        FormsComponents\TextInput::make('code')
                            ->label('租户编码')
                            ->required()
                            ->disabled()
                            ->maxLength(32)
                            ->helperText('默认会自动生成'),

                        FormsComponents\TextInput::make('domain')
                            ->label('租户域名')
                            ->required()
                            ->maxLength(255)
                            ->helperText('默认根据租户名称生成，可自行调整。'),

                        FormsComponents\Select::make('status')
                            ->label('状态')
                            ->required()
                            ->options([
                                1 => '正常',
                                0 => '禁用',
                            ])
                            ->default(1),
                    ])->columns(2),
                Components\Section::make('联系人信息')
                    ->schema([
                        FormsComponents\TextInput::make('contact_name')
                            ->label('联系人姓名')
                            ->required()
                            ->maxLength(64),
                        FormsComponents\TextInput::make('contact_email')
                            ->label('联系人邮箱')
                            ->required()
                            ->maxLength(128),
                        FormsComponents\TextInput::make('contact_mobile')
                            ->label('联系人手机号')
                            ->required()
                            ->maxLength(32),
                        FormsComponents\TextInput::make('address')
                            ->label('联系地址')
                            ->required()
                            ->maxLength(256),
                        
                        FormsComponents\FileUpload::make('logo')
                            ->label('租户logo')
                            ->maxSize(1024 * 1024)
                            ->acceptedFileTypes(['image/*']),
                    ])->columns(2),
                Components\Section::make('数据库信息')
                    ->schema([
                        FormsComponents\TextInput::make('database')
                            ->label('数据库名称')
                            ->required()
                            ->maxLength(64),
                        FormsComponents\TextInput::make('database_host')
                            ->label('数据库主机')
                            ->required()
                            ->maxLength(64),
                        FormsComponents\TextInput::make('database_port')
                            ->label('数据库端口')
                            ->required()
                            ->minValue(0)  
                            ->maxValue(65535),
                        FormsComponents\TextInput::make('database_username')
                                ->label('数据库用户名')
                                ->required()
                                ->maxLength(64),
                        FormsComponents\TextInput::make('database_password')
                            ->label('数据库密码')
                            ->required()
                            ->password()
                            ->maxLength(64),
                    ]),
            ]);
    }
}
