import { BrowserRouter, Navigate, Route, Routes } from 'react-router'
import AppLayout from './layouts/AppLayout.tsx'
import ApplicationPage from './pages/configs/application/index.tsx'
import CategoryPage from './pages/configs/category/index.tsx'
import HabitsPage from './pages/habits/index.tsx'
import MonthPage from './pages/home/month/index.tsx'
import TodayPage from './pages/home/today/index.tsx'
import WeekPage from './pages/home/wek/index.tsx'
import FoodPage from './pages/routine/food/index.tsx'
import TrainingPage from './pages/routine/training/index.tsx'
import WalkPage from './pages/routine/walk/index.tsx'

function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route element={<AppLayout />}>
          <Route index element={<TodayPage />} />
          <Route path="semana" element={<WeekPage />} />
          <Route path="mes" element={<MonthPage />} />
          <Route path="habitos" element={<HabitsPage />} />
          <Route path="rotinas" element={<FoodPage />} />
          <Route path="rotinas/treino" element={<TrainingPage />} />
          <Route path="rotinas/caminhada" element={<WalkPage />} />
          <Route path="configuracao" element={<ApplicationPage />} />
          <Route path="configuracao/categorias" element={<CategoryPage />} />
          <Route path="*" element={<Navigate to="/" replace />} />
        </Route>
      </Routes>
    </BrowserRouter>
  )
}

export default App
