import CheckIcon from '@mui/icons-material/Check'
import MenuIcon from '@mui/icons-material/Menu'
import AppBar from '@mui/material/AppBar'
import Box from '@mui/material/Box'
import Drawer from '@mui/material/Drawer'
import IconButton from '@mui/material/IconButton'
import List from '@mui/material/List'
import ListItemButton from '@mui/material/ListItemButton'
import ListItemText from '@mui/material/ListItemText'
import Toolbar from '@mui/material/Toolbar'
import Typography from '@mui/material/Typography'
import { useState } from 'react'
import { Link, useLocation } from 'react-router'
import { iosBar } from '../theme/theme.ts'
import { sectionForPath } from './navigation.ts'

function SectionDrawer() {
  const { pathname } = useLocation()
  const section = sectionForPath(pathname)
  const [open, setOpen] = useState(false)

  if (!section) return null

  return (
    <>
      <AppBar
        position="fixed"
        elevation={0}
        sx={(theme) => ({
          color: 'text.primary',
          pt: 'env(safe-area-inset-top)',
          ...iosBar(theme, 'top'),
        })}
      >
        <Toolbar sx={{ minHeight: 44, position: 'relative' }}>
          <IconButton
            edge="start"
            color="inherit"
            aria-label={`Abrir menu de ${section.label}`}
            onClick={() => setOpen(true)}
            sx={{ ml: -0.5 }}
          >
            <MenuIcon />
          </IconButton>
          <Typography
            component="p"
            sx={{
              position: 'absolute',
              left: 56,
              right: 56,
              textAlign: 'center',
              fontSize: '1.0625rem',
              fontWeight: 600,
              lineHeight: 1.2,
              pointerEvents: 'none',
            }}
          >
            {section.label}
          </Typography>
        </Toolbar>
      </AppBar>
      <Drawer
        anchor="left"
        open={open}
        onClose={() => setOpen(false)}
        slotProps={{
          paper: {
            sx: { bgcolor: 'background.default', backgroundImage: 'none' },
          },
        }}
      >
        <Box
          sx={{ width: 'min(320px, 88vw)', pt: 'env(safe-area-inset-top)' }}
          role="presentation"
        >
          <Typography
            variant="body2"
            color="text.secondary"
            sx={{ px: 4, pt: 2, pb: 1 }}
          >
            {section.label}
          </Typography>
          <List
            disablePadding
            sx={{
              mx: 2,
              overflow: 'hidden',
              bgcolor: 'background.paper',
              borderRadius: '10px',
            }}
          >
            {section.links.map((link) => {
              const selected = pathname === link.to
              return (
                <ListItemButton
                  key={link.to}
                  component={Link}
                  to={link.to}
                  selected={selected}
                  onClick={() => setOpen(false)}
                  sx={{
                    minHeight: 44,
                    px: 2,
                    '&.Mui-selected': {
                      bgcolor: 'transparent',
                    },
                  }}
                >
                  <ListItemText
                    primary={link.label}
                    slotProps={{
                      primary: { sx: { fontSize: '1.0625rem' } },
                    }}
                  />
                  {selected ? (
                    <CheckIcon fontSize="small" sx={{ color: 'primary.main' }} />
                  ) : null}
                </ListItemButton>
              )
            })}
          </List>
        </Box>
      </Drawer>
    </>
  )
}

export default SectionDrawer
