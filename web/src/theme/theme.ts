import type { Theme } from '@mui/material/styles'
import { createTheme } from '@mui/material/styles'

export const theme = createTheme({
  cssVariables: {
    colorSchemeSelector: 'data-mui-color-scheme',
  },
  colorSchemes: {
    light: {
      palette: {
        primary: {
          main: '#1f4387',
          contrastText: '#FFFFFF',
        },
        secondary: {
          main: '#202024',
        },
        background: {
          default: '#F2F2F7',
          paper: '#FFFFFF',
        },
        text: {
          primary: '#000000',
          secondary: '#202024',
        },
        divider: 'rgba(29, 29, 32, 0.29)',
      },
    },
    dark: {
      palette: {
        primary: {
          main: '#FF9F0A',
          contrastText: '#1C1C1E',
        },
        secondary: {
          main: '#8E8E93',
        },
        background: {
          default: '#000000',
          paper: '#1C1C1E',
        },
        text: {
          primary: '#FFFFFF',
          secondary: 'rgba(235, 235, 245, 0.6)',
        },
        divider: 'rgba(84, 84, 88, 0.65)',
      },
    },
  },
  shape: {
    borderRadius: 10,
  },
  typography: {
    fontFamily:
      '-apple-system, BlinkMacSystemFont, "SF Pro Text", "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif',
    button: {
      textTransform: 'none',
      fontWeight: 600,
    },
  },
  components: {
    MuiButton: {
      defaultProps: {
        disableElevation: true,
      },
      styleOverrides: {
        root: {
          borderRadius: 10,
        },
      },
    },
    MuiCssBaseline: {
      styleOverrides: {
        body: {
          minHeight: '100dvh',
        },
      },
    },
  },
})

export function iosBar(theme: Theme, edge: 'top' | 'bottom') {
  return {
    backgroundImage: 'none',
    backdropFilter: 'saturate(180%) blur(20px)',
    WebkitBackdropFilter: 'saturate(180%) blur(20px)',
    ...theme.applyStyles('light', {
      backgroundColor: 'rgba(249, 249, 249, 0.82)',
    }),
    ...theme.applyStyles('dark', {
      backgroundColor: 'rgba(28, 28, 30, 0.72)',
    }),
    ...(edge === 'top'
      ? { borderBottom: '0.5px solid', borderColor: 'divider' }
      : { borderTop: '0.5px solid', borderColor: 'divider' }),
  }
}
