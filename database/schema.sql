create table if not exists public.cip_kanban_cards (
  id uuid primary key default gen_random_uuid(),
  title text not null check (char_length(trim(title)) between 1 and 100),
  description text not null default '' check (char_length(description) <= 600),
  owner text not null default '' check (char_length(owner) <= 80),
  stage text not null default 'demonstracao'
    check (stage in ('demonstracao','escopo','proposta','contrato')),
  created_by uuid not null default auth.uid() references auth.users(id) on delete cascade,
  created_at timestamptz not null default now(),
  updated_at timestamptz not null default now()
);
create index if not exists cip_kanban_cards_stage_updated_idx
  on public.cip_kanban_cards(stage, updated_at desc);
alter table public.cip_kanban_cards enable row level security;
grant select, insert, update, delete on public.cip_kanban_cards to authenticated;
drop policy if exists "CIP members can read cards" on public.cip_kanban_cards;
create policy "CIP members can read cards" on public.cip_kanban_cards
  for select to authenticated using (true);
drop policy if exists "CIP members can create cards" on public.cip_kanban_cards;
create policy "CIP members can create cards" on public.cip_kanban_cards
  for insert to authenticated with check (auth.uid() = created_by);
drop policy if exists "CIP members can update cards" on public.cip_kanban_cards;
create policy "CIP members can update cards" on public.cip_kanban_cards
  for update to authenticated using (true) with check (true);
drop policy if exists "CIP members can delete cards" on public.cip_kanban_cards;
create policy "CIP members can delete cards" on public.cip_kanban_cards
  for delete to authenticated using (true);
