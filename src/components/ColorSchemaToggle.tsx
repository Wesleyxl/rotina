import { ToggleButton, ToggleButtonGroup } from '@mui/material'
import { useColorScheme } from '@mui/material/styles'

const apparencesMode = [
  { value: 'light', label: 'Claro' },
  { value: 'dark', label: 'Escuro' },
  { value: 'system', label: 'Sistema' },
]

function ColorSchemaToggle() {
  const { mode, setMode } = useColorScheme()

  if (!mode) return null

  return (
    <ToggleButtonGroup
      exclusive
      value={mode}
      aria-label="Aparência"
      onChange={(_event, value) => {
        if (value) {
          setMode(value)
        }
      }}
    >
      {apparencesMode.map((item) => (
        <ToggleButton key={item.value} value={item.value}>
          {item.label}
        </ToggleButton>
      ))}
    </ToggleButtonGroup>
  )
}

export default ColorSchemaToggle
