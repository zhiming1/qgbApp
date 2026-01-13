<?php

namespace App\Filament\Resources\Tenants;

use App\Filament\Resources\Tenants\Pages\CreateTenant;
use App\Filament\Resources\Tenants\Pages\EditTenant;
use App\Filament\Resources\Tenants\Pages\ListTenants;
use App\Filament\Resources\Tenants\Pages\ViewTenant;
use App\Filament\Resources\Tenants\Schemas\TenantForm;
use App\Filament\Resources\Tenants\Schemas\TenantInfolist;
use App\Filament\Resources\Tenants\Tables\TenantsTable;
use App\Models\Tenant;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Psy\Util\Str;

class TenantResource extends Resource
{
    protected static ?string $model = Tenant::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Tenant';

    protected static UnitEnum|string|null $navigationGroup = '系统管理';
    
    
    protected static ?string $navigationLabel = '租户管理';

    public static function form(Schema $schema): Schema
    {
        return TenantForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TenantInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TenantsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    /**
     * 创建租户前，对表单数据做一次兜底处理
     * （保证 code / domain 一定有值）
     */
    public static function mutateFormDataBeforeCreate(array $data): array
    {
        // code 兜底自动生成
        if (blank($data['code'] ?? null)) {
            $data['code'] = static::generateCode();
        }

        // domain 兜底自动生成（基于 name）
        if (blank($data['domain'] ?? null) && !blank($data['name'] ?? null)) {
            $data['domain'] = static::generateDomain($data['name']);
        }

        return $data;
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        // 更新时如果 code 被清空，也重新生成一个
        if (blank($data['code'] ?? null)) {
            $data['code'] = static::generateCode();
        }

        return $data;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTenants::route('/'),
            'create' => CreateTenant::route('/create'),
            'view' => ViewTenant::route('/{record}'),
            'edit' => EditTenant::route('/{record}/edit'),
        ];
    }
}
