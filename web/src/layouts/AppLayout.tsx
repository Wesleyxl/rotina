import Box from '@mui/material/Box'
import { Outlet } from 'react-router'
import BottomNav from './BottomNav.tsx'
import SectionDrawer from './SectionDrawer.tsx'

function AppLayout() {
  return (
    <>
      <SectionDrawer />
      <Box
        component="main"
        sx={{
          minHeight: '100dvh',
          pt: 'calc(44px + env(safe-area-inset-top))',
          pb: 'calc(49px + env(safe-area-inset-bottom))',
        }}
      >
        <Outlet />
      </Box>
      <BottomNav />
    </>
  )
}

export default AppLayout
