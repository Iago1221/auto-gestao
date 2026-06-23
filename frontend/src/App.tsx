import { BrowserRouter, Route, Routes } from 'react-router-dom'
import { Layout } from './components/Layout'
import { DashboardPage } from './pages/DashboardPage'
import { ClientesPage } from './pages/ClientesPage'
import { VeiculosPage } from './pages/VeiculosPage'
import { FornecedoresPage } from './pages/FornecedoresPage'
import { ItensPage } from './pages/ItensPage'
import { ServicosPage } from './pages/ServicosPage'
import { OrdensServicoPage } from './pages/OrdensServicoPage'
import { AgendamentosPage } from './pages/AgendamentosPage'

function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route element={<Layout />}>
          <Route index element={<DashboardPage />} />
          <Route path="clientes" element={<ClientesPage />} />
          <Route path="veiculos" element={<VeiculosPage />} />
          <Route path="fornecedores" element={<FornecedoresPage />} />
          <Route path="itens" element={<ItensPage />} />
          <Route path="servicos" element={<ServicosPage />} />
          <Route path="ordens-servico" element={<OrdensServicoPage />} />
          <Route path="agendamentos" element={<AgendamentosPage />} />
        </Route>
      </Routes>
    </BrowserRouter>
  )
}

export default App
