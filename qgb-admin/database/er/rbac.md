```mermaid
flowchart TB
  %% 租户边界
  T[Tenant tenants] --> U[Users users]
  T --> D[Departments departments]
  T --> P[Positions positions]
  T --> RG[Role Groups role_groups]
  T --> R[Roles roles]
  T --> PG[Permission Groups permission_groups]
  T --> PER[Permissions permissions]
  T --> M[Menus menus]
  T --> OL[Operation Logs operation_logs]

  %% 组织结构
  D -->|tree parent_id| D
  U -->|department_id| D
  U --> UP[user_positions]
  UP --> P

  %% 角色体系
  RG --> R
  U --> UR[user_role]
  UR --> R

  %% 权限体系
  PG --> PER
  PER -->|tree parent_id| PER
  R --> RP[role_permission]
  RP --> PER

  %% 菜单体系
  M -->|tree parent_id| M
  M -->|permission_id 可空| PER

  %% 可选：按角色直接控菜单
  R --> RM[role_menu]
  RM --> M
```
