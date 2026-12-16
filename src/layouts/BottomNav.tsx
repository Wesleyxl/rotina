import CalendarMonthIcon from '@mui/icons-material/CalendarMonth'
import HomeIcon from '@mui/icons-material/Home'
import SettingsIcon from '@mui/icons-material/Settings'
import TaskAltIcon from '@mui/icons-material/TaskAlt'
import BottomNavigation from '@mui/material/BottomNavigation'
import BottomNavigationAction from '@mui/material/BottomNavigationAction'
import Paper from '@mui/material/Paper'
import type { ComponentType } from 'react'
import { Link, useLocation } from 'react-router'
import { iosBar } from '../theme/theme.ts'
import { sectionForPath } from './navigation.ts'

const NAV_HEIGHT = 80

const items: { label: string; to: string; icon: ComponentType }[] = [
  { label: 'Início', to: '/', icon: HomeIcon },
  { label: 'Hábitos', to: '/habitos', icon: TaskAltIcon },
  { label: 'Rotinas', to: '/rotinas', icon: CalendarMonthIcon },
  { label: 'Configuração', to: '/configuracao', icon: SettingsIcon },
]

function BottomNav() {
  const { pathname } = useLocation()
  const current = sectionForPath(pathname)?.to ?? false

  return (
    <Paper
      component="nav"
      square
      aria-label="Navegação principal"
      elevation={0}
      sx={(theme) => ({
        position: 'fixed',
        left: 0,
        right: 0,
        bottom: 0,
        zIndex: theme.zIndex.appBar,
        pb: 'env(safe-area-inset-bottom)',
        ...iosBar(theme, 'bottom'),
      })}
    >
      <BottomNavigation
        showLabels
        value={current}
        sx={{ height: NAV_HEIGHT, bgcolor: 'transparent', paddingBottom: 3 }}
      >
        {items.map((item) => {
          const Icon = item.icon
          return (
            <BottomNavigationAction
              key={item.to}
              label={item.label}
              value={item.to}
              icon={<Icon />}
              component={Link}
              to={item.to}
              sx={{
                minWidth: 0,
                px: 0.5,
                py: 0.5,
                color: 'text.secondary',
                '& .MuiSvgIcon-root': { fontSize: 26 },
                '&.Mui-selected': {
                  color: 'primary.main',
                },
                '& .MuiBottomNavigationAction-label': {
                  fontSize: '0.625rem',
                  fontWeight: 500,
                  lineHeight: 1.2,
                  whiteSpace: 'nowrap',
                  '&.Mui-selected': {
                    fontSize: '0.625rem',
                  },
                },
              }}
            />
          )
        })}
      </BottomNavigation>
    </Paper>
  )
}

export default BottomNav
