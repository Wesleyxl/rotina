export type SectionLink = {
  label: string
  to: string
}

export type Section = {
  label: string
  to: string
  links: SectionLink[]
}

export const sections: Section[] = [
  {
    label: 'Início',
    to: '/',
    links: [
      { label: 'Hoje', to: '/' },
      { label: 'Semana', to: '/semana' },
      { label: 'Mês', to: '/mes' },
    ],
  },
  {
    label: 'Hábitos',
    to: '/habitos',
    links: [{ label: 'Hábitos', to: '/habitos' }],
  },
  {
    label: 'Rotinas',
    to: '/rotinas',
    links: [
      { label: 'Alimentação', to: '/rotinas' },
      { label: 'Treino', to: '/rotinas/treino' },
      { label: 'Caminhada', to: '/rotinas/caminhada' },
    ],
  },
  {
    label: 'Configuração',
    to: '/configuracao',
    links: [
      { label: 'Perfil', to: '/configuracao' },
      { label: 'Categorias', to: '/configuracao/categorias' },
    ],
  },
]

function matchesPath(pathname: string, to: string) {
  if (to === '/') return pathname === '/'
  return pathname === to || pathname.startsWith(`${to}/`)
}

export function sectionForPath(pathname: string) {
  return sections.find(
    (section) =>
      matchesPath(pathname, section.to) ||
      section.links.some((link) => matchesPath(pathname, link.to)),
  )
}
