import { NavLink, Outlet } from 'react-router-dom'

const links = [
  { to: '/', label: 'Dashboard' },
  { to: '/clientes', label: 'Clientes' },
  { to: '/veiculos', label: 'Veículos' },
  { to: '/ordens-servico', label: 'Ordens de Serviço' },
  { to: '/agendamentos', label: 'Agenda' },
  { to: '/servicos', label: 'Serviços' },
  { to: '/itens', label: 'Estoque' },
  { to: '/fornecedores', label: 'Fornecedores' },
]

export function Layout() {
  return (
    <div className="app-layout">
      <aside className="sidebar">
        <div className="sidebar-brand">
          AutoGestão
          <span>Lavação & Oficina</span>
        </div>
        <nav>
          {links.map((l) => (
            <NavLink key={l.to} to={l.to} end={l.to === '/'}>
              {l.label}
            </NavLink>
          ))}
        </nav>
      </aside>
      <main className="main-content">
        <Outlet />
      </main>
    </div>
  )
}
