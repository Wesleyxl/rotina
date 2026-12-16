import Typography from '@mui/material/Typography'
import ColorSchemaToggle from '../../../components/ColorSchemaToggle'

function ApplicationPage() {
  return (
    <Typography variant="h5" component="h1" sx={{ px: 2, pt: 2 }}>
      Application Page
      <ColorSchemaToggle />
    </Typography>
  )
}

export default ApplicationPage
