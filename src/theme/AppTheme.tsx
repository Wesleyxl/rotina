import CssBaseline from '@mui/material/CssBaseline'
import InitColorSchemeScript from '@mui/material/InitColorSchemeScript'
import { ThemeProvider } from '@mui/material/styles'
import type { ReactNode } from 'react'
import { theme } from './theme.ts'

const MODE_STORAGE_KEY = 'rotina-mode'
const COLOR_SCHEME_STORAGE_KEY = 'rotina-color-scheme'

export function AppTheme({ children }: { children: ReactNode }) {
  return (
    <>
      <InitColorSchemeScript
        defaultMode="light"
        modeStorageKey={MODE_STORAGE_KEY}
        colorSchemeStorageKey={COLOR_SCHEME_STORAGE_KEY}
      />
      <ThemeProvider
        theme={theme}
        defaultMode="light"
        disableTransitionOnChange
        modeStorageKey={MODE_STORAGE_KEY}
        colorSchemeStorageKey={COLOR_SCHEME_STORAGE_KEY}
      >
        <CssBaseline />
        {children}
      </ThemeProvider>
    </>
  )
}
