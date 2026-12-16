# Plano de desenvolvimento — Meu Planner

Status geral: fase 1 feita; fase 2 em andamento; fase 3 em andamento
Foco atual: Fase 3 — login e planner no banco
Última atualização: 2026-12-15
Spec: [planner.md](planner.md)
Seed: [routine.seed.json](routine.seed.json)

Este arquivo é o rastreador de execução. A spec em `planner.md` define o requisito. Se os dois divergirem, seguir a spec e anotar a decisão no registro da etapa.

## Estado do repositório

- Scaffold Vite + React + TypeScript. Pacote `meu-planner`. MUI 9, React Router 7 e ícones MUI.
- Casca navegável: `/today`, `/day/:date`, `/week`, `/routine`, `/health`, `/habits`, `/settings`. Barra inferior no mobile, sidebar no desktop. Rotas em estado vazio. Ajustes mostra aparência, português (Brasil) e `America/Sao_Paulo`.
- PWA configurado no Vite: manifest, ícones e service worker do app shell no build. No `npm run dev` o service worker fica desligado. Ainda não há fila offline.
- Seed em `src/data/routine.seed.json`, validado com Zod e reimportado de forma idempotente a cada abertura. Estado local em IndexedDB (Dexie, `src/services/indexeddb-planner-repository.ts`) atrás do contrato `PlannerRepository`. Telas Hoje/Dia, Semana, Rotina, Saúde, Hábitos e Ajustes leem e gravam esse estado. Sem API. Testes em `npm test` (Vitest: domínio, repositório com `fake-indexeddb` e interface com Testing Library em jsdom).
- Seed de referência: 100 blocos em `routineTemplates`, `weeklyOverview`, `mealGuide`, `strength`, `cardio`, `habits`, `profileFields`.

## Protocolo de atualização

Status de cada etapa: `pendente`, `em andamento`, `feito` ou `bloqueado`.

- Ao começar o que foi pedido: mudar a etapa para `em andamento`, colocar a data e limitar o diff a essa etapa. Atualizar `Foco atual` e `Última atualização` no topo.
- Ao concluir um item: marcar `[ ]` e acrescentar uma linha no registro da etapa (data, o que ficou pronto, como foi verificado).
- Ao fechar a etapa: status `feito`, limitações reais e o próximo foco.
- Não marcar `feito` sem o critério da etapa. Teste ou build exigido precisa ter rodado.
- Não antecipar fase futura com tela ou integração que pareça funcionar.
- Fases 2 a 5 só ganham subtarefas quando a fase anterior estiver `feito`.

## Decisões fechadas

- Integração Google somente leitura. Token só no servidor, nunca em `VITE_*`, localStorage, IndexedDB ou bundle.
- Evento de dia inteiro aparece e não bloqueia a rotina, salvo opção explícita futura.
- Backend somente depois do MVP local.
- Progresso das ocorrências da agenda e progresso dos hábitos são cálculos separados.
- Duração de reunião no seed é 60 min; ajuste fica no editor.
- Interface em português do Brasil. Nomes de código em inglês.
- Sem tokens no Git ou no bundle. Sem exigir dados pessoais no MVP.
- Regras de negócio fora dos componentes React.
- Fuso padrão `America/Sao_Paulo`. `weekday` ISO: 1 = segunda, 7 = domingo.
- Seed é dado, não instrução executável. Segunda importação não apaga edição já salva.

## Fase 1 — Planner local

Entrega sem Google e sem servidor. Dados só no dispositivo.

### Etapa 1.1 — Casca do app

Status: feito

Objetivo: projeto navegável, mobile-first, com rotas e tema, ainda sem motor de agenda.

Fora de escopo: seed no app, IndexedDB, geração de agenda, editor, saúde, hábitos, PWA, API, Google, push.

Critério: `npm run dev` abre o shell e a navegação troca de rota. Cada rota mostra estado vazio.

Limitações: Ajustes mostra a configuração inicial (aparência, idioma e fuso), não um vazio genérico. `calendar/`, `notifications/`, `services/`, `data/`, `tests/`, `domain/agenda/` e `domain/habits/` só reservam a pasta. A spec continua em `.cursor/wiki/planner.md`; `docs/PLANNER_CURSOR.md` não foi duplicado. Sem Vitest nesta etapa.

- [ ] Ajustar o nome do pacote (hoje `blog`) e manter scripts `dev`, `build` e `lint`
- [ ] Criar a estrutura da seção 6 de `planner.md`, sem a pasta `api/`
- [ ] React Router: `/today`, `/day/:date`, `/week`, `/routine`, `/health`, `/habits`, `/settings`
- [ ] Layout mobile-first: navegação inferior no mobile, sidebar no desktop, safe area, alvo de toque de pelo menos 44px
- [ ] Tema claro, modo escuro opcional; categorias com cor e texto ou ícone (trabalho, estudo, alimentação, força, cardio, lazer, descanso)
- [ ] Locale pt-BR e fuso padrão `America/Sao_Paulo` na configuração inicial
- [ ] Rotas com estado vazio, sem lógica de agenda

Registro:

- 2026-12-14 — Rastreador criado com o repositório no scaffold.
- 2026-12-14 — MUI 9 e Emotion instalados. Tema em `src/app/theme.ts`: claro, escuro e sistema, fundo neutro, alvo de toque de 44px, locale pt-BR. Categorias com cor e nome; Pessoal e Deslocamento ganharam cor própria porque estão no seed. Verificado no Chrome em `http://127.0.0.1:5173/`: Claro e Escuro trocam o fundo e as cores de Trabalho e Alimentação; os botões ficam com 50px de altura. Ícones, navegação, rotas e fuso continuam pendentes.
- 2026-12-14 — Casca navegável. Pacote `meu-planner`, React Router 7 e ícones MUI. `/` abre Hoje. Sidebar a partir de 900px; abaixo disso, barra inferior com as seis áreas. Data inválida e caminho inexistente têm estado próprio. `/day/2026-12-14` formata a segunda-feira e mantém Hoje selecionado. Verificado no Chrome: clique em Semana e Saúde sem recarregar a página; Claro e Escuro trocam o fundo; alvos de toque com pelo menos 44px; em 390px a barra não estoura a largura. `tsc -b` e `oxlint` passaram.

### Etapa 1.2 — Seed, tipos e validação

Status: feito

Objetivo: o seed versionado vira dado tipado e importável sem destruir edição local.

Fora de escopo: tela do dia, editor visual, IndexedDB completo (a persistência que impede sobrescrever edição entra na 1.4; aqui a regra de importação já existe e é testável).

Critério: segunda importação não duplica blocos nem hábitos e não apaga o que já foi editado.

Limitações: a importação é pura e testada em memória; IndexedDB entra na 1.4. `weeklyOverview`, `mealGuide`, `strength`, `cardio` e `notes` voltam do seed em toda importação — edição desses catálogos ainda não é preservada. `weeklyOverviewRole` fica `initial-reference`; sincronizar a visão da semana com os templates é a etapa 1.6. Intervalo que cruza a meia-noite é rejeitado. A condição do treino de sexta (`minProgramWeek: 3` e confirmação de recuperação) é guardada no bloco e ainda não liga a sessão; isso é o motor, etapa 1.3. Item não editado que sai do seed é removido; item editado ou criado pelo usuário permanece com o mesmo id. Campos de perfil ganham chave estável a partir do rótulo da planilha. Nenhuma tela importa o seed, e o build de produção não leva esse JSON.

- [ ] Copiar o seed para `src/data/routine.seed.json`
- [ ] Schema Zod e tipos de domínio para templates, `weeklyOverview`, `mealGuide`, `strength`, `cardio`, `habits` e `profileFields`
- [ ] IDs de template imutáveis; duração derivada de `start` e `end`
- [ ] Importação idempotente com IDs estáveis
- [ ] Não sobrescrever templates, hábitos ou preferências já editados
- [ ] Teste da segunda importação

Registro:

- 2026-12-14 — Seed copiado para `src/data/routine.seed.json` e validado com Zod estrito (100 blocos, 7 hábitos, guia, força, cardio e perfil). Duração calculada de `start` e `end`. Segunda importação preserva bloco, hábito, fuso, início da semana e perfil editados, não duplica ids e remove o que saiu do seed sem edição. Verificado com `npm test` (15), `npm run lint` e `npm run build`. O JS de produção não contém o texto do seed. Nenhuma tela mudou, então não houve passagem no browser.

### Etapa 1.3 — Motor da agenda

Status: feito

Objetivo: funções puras que recebem data, templates, exceções, conclusões e preferências e devolvem o modelo do dia, sem DOM.

Fora de escopo: eventos Google e conflitos com calendário (fase 4). Não simular Google.

Critério: suíte Vitest do domínio verde, cobrindo os cenários locais abaixo.

Limitações: nenhuma tela consome o motor. A semana do programa tem 7 dias civis a partir da data de início, inclusive; sem essa data, ou antes dela, a progressão é referência. O treino condicional vira o bloco "Descanso ou tempo livre", fora da taxa e das atrasadas. Confirmação de recuperação é um booleano da chamada e começa desligada. Descanso planejado entra na taxa quando é marcável, mas não aparece como atraso. Opcional é campo do bloco, não o guia de refeição. `blocked` e `cancelled` saem sempre falsos; a taxa já os ignora. Sobreposição local só é listada em `overlaps`. Vigência inclusiva. Relógio via Intl. Conflito com Google continua na fase 4.

- [ ] Converter a data selecionada para o fuso configurado e obter o weekday ISO
- [ ] Expandir templates ativos e vigentes; aplicar exceções pontuais
- [ ] Sexta nas semanas 1–2: treino extra não é obrigatório; a janela vira descanso ou livre
- [ ] Sem data de início do programa: progressão é referência e a sessão extra não liga sozinha
- [ ] Agora, próxima e atrasadas somente quando a data selecionada é hoje
- [ ] Concluir a atual destaca a próxima pendente sem iniciá-la antes do horário e sem marcá-la atrasada
- [ ] Progresso = feitos / aplicáveis, por instância única; excluir canceladas, bloqueadas, puladas e opcionais não ativadas
- [ ] Se não houver item elegível, estado vazio, sem divisão por zero
- [ ] Intervalo `[start, end)` : término exatamente no início da próxima não é conflito
- [ ] Pular fica de fora da taxa e a quantidade pulada aparece separada
- [ ] Descanso planejado não entra como falha
- [ ] Vitest dos cenários locais da tabela de aceite em `planner.md` (sem Google)

Registro:

- 2026-12-14 — Motor puro em `src/domain/agenda/`. `buildDayAgenda` expande o dia no fuso configurado, aplica exceção e condição de programa, e devolve agora, próxima, atrasadas, tempo livre e progresso. Segunda 14/12/2026 às 07:45 deixa Inglês em andamento e a próxima às 08:30; concluir Inglês destaca Notícias sem iniciá-la. Terça não usa o relógio. A conclusão fica na data da chave `templateId:YYYY-MM-DD`. Sexta nas semanas 1–2 vira descanso. Verificado com `npm test` (38), `npm run lint` e `npm run build`. Nenhuma tela mudou.

### Etapa 1.4 — Repositório local

Status: feito

Objetivo: conclusões, pulos, exceções, hábitos e ajustes sobrevivem ao reload e ficam presos à data.

Critério: marcar inglês numa segunda e recarregar mantém o feito só naquela data; outra segunda não herda a conclusão.

Limitações: pendente é ausência de registro (desfazer apaga a linha). A gravação é um diff por tabela entre o estado anterior e o novo, numa transação; não há fila offline nem versão por registro (fase 2/3). Se o chunk do seed não carregar, o app abre com o que já está salvo e pula a reimportação.

- [ ] IndexedDB com Dexie: templates, exceções, ocorrências, hábitos e ajustes
- [ ] Chave estável da ocorrência recorrente: `templateId:YYYY-MM-DD`
- [ ] Concluir, desfazer e pular persistem após reload
- [ ] Edição de horário não gera uma conclusão nova
- [ ] Importação do seed continua idempotente em cima do que já está salvo
- [ ] Teste do critério da segunda do inglês

Registro:

- 2026-12-14 — Dexie 4 com as tabelas `templates`, `exceptions`, `occurrences`, `habits`, `habitLogs` e `meta` (preferências, catálogos e programa). `loadPlannerState` lê o salvo e reaplica o seed. Comandos puros em `src/domain/planner/`. Verificado em `src/tests/planner-repository.test.ts` com `fake-indexeddb`: inglês feito em 14/12 continua feito após reabrir o banco e 07/12 e 21/12 ficam pendentes; desfazer e pular persistem; editar o horário não cria registro novo; segunda e terceira importação dão o mesmo estado, sem id repetido.

### Etapa 1.5 — Tela do dia

Status: feito

Objetivo: consulta do dia atual e de qualquer outra data, com destaque, timeline e progresso.

Critério: abrir numa terça mostra a agenda de terça, sem destaque temporal de “agora”. Voltar a uma segunda passada mostra a conclusão daquela data.

Limitações: a contagem regressiva anda a cada 30 s (o relógio mostra HH:mm). A virada da meia-noite usa um timer até o fim do dia no fuso e não tem teste automatizado. Atrasadas saem da timeline e ficam numa seção própria com concluir, pular e reagendar. Reagendar é exceção `override` só daquela data. A "Semana" também ganhou resumo por dia, sem ser item desta etapa. Estados offline e de Google não existem ainda (fases 2 e 4).

- [ ] Cabeçalho com a data, botão Hoje e relógio em pt-BR
- [ ] Seletor Seg–Dom da semana, dia do mês, semana anterior e próxima
- [ ] Card Agora: título, categoria, horário, duração restante e concluir
- [ ] Sem atividade em andamento: tempo livre e a próxima
- [ ] Card Próxima com contagem regressiva e horário inicial real
- [ ] Timeline ordenada: início e fim, título, duração, categoria, conteúdo expandível, checkbox
- [ ] Concluir, desfazer, pular e reagendar só nesta data
- [ ] Separar atrasadas das próximas e oferecer voltar a elas
- [ ] Progresso do dia e estado vazio
- [ ] Estados de carregando e sem agenda
- [ ] Em outro dia, não usar o relógio para marcar atividade em andamento
- [ ] Atualizar a cada 30 segundos com o app aberto, em `visibilitychange` / foco e ao cruzar meia-noite; não persistir `now`

Registro:

- 2026-12-14 — `DayView` em `src/features/agenda/` serve `/today` e `/day/:date`; `useNow` mantém o relógio só em memória. Verificado em `src/tests/planner-ui.test.tsx` com o relógio fixo em segunda 07:45: Agora mostra Inglês e a próxima às 08:30; concluir destaca Notícias; após remontar o app o checkbox continua marcado; terça não tem card Agora e mostra a caminhada; a segunda anterior não herda o feito; pular tira da taxa e mostra "1 pulada". Não houve passagem visual no navegador: o navegador do IDE não alcança o `vite preview` dentro do WSL.

### Etapa 1.6 — Editor de rotina

Status: feito

Objetivo: editar a recorrência e abrir exceção sem apagar histórico nem duplicar refeição.

Critério: editar um bloco não recria conclusão já registrada. O guia de refeição não cria bloco duplicado; o vínculo é explícito.

Limitações: alteração "desta data em diante" encerra a versão antiga no dia anterior (`validTo`) e cria outra com id novo e `seriesId`; conclusões e exceções da data em diante migram para a nova. Remover também só encerra a vigência. Cada edição futura gera uma versão nova; não há compactação. O vínculo inicial dos blocos do seed com o guia é sugerido uma vez na adoção (título/categoria) e gravado em `mealGuideId`; depois disso só o editor muda. A exceção de uma data não altera o vínculo com o guia. O seed não tem ceia: ela entra pelo editor como bloco opcional. Não há criação de bloco avulso numa data (`add`) pela interface.

- [ ] CRUD de templates por dia e horário
- [ ] Duplicar dia
- [ ] Ativar e desativar
- [ ] Exceção só nesta data ou em todas as ocorrências futuras
- [ ] Alteração futura pede confirmação e preserva histórico por vigência, sem apagar a definição
- [ ] Campo explícito `mealGuideId` ou `detailRef`; não depender de busca por palavra
- [ ] Ceia opcional; quinta e fim de semana podem ter horários diferentes
- [ ] `weeklyOverview` sincronizado com templates editados ou identificado como referência inicial

Registro:

- 2026-12-14 — Regras em `src/domain/routine/editor.ts`; tela em `src/features/routine/`. `weeklyOverview` segue `initial-reference` e a Semana diz isso na tela. Verificado em `src/tests/planner-domain.test.ts` (exceção só em 14/12; versão futura mantém 07/12 e leva a conclusão de 21/12 sem duplicar; desativar some só do futuro; ceia opcional fora da taxa; duplicar quinta para domingo; vínculo `routine-4-13` → jantar) e em `planner-ui.test.tsx` (editar título pede confirmação; hoje mostra o novo título após reabrir, 07/12 mostra o antigo).

### Etapa 1.7 — Saúde e hábitos

Status: feito

Objetivo: guias de alimentação, treino e caminhada, mais checklist de hábitos com porcentagem própria.

Critério: concluir um bloco da agenda não altera o checklist de hábitos, e o inverso também não.

Limitações: a confirmação de recuperação é por data, dada no bloco "Descanso ou tempo livre" da sexta. Coincidência caminhada × força e a folga do sábado são verificadas e avisadas na aba, não bloqueiam a edição. Não há registro de sessões de treino separado da agenda. Hábito não tem campo "opcional"; o "Descanso" está disponível em qualquer hábito e conta como cumprido.

- [ ] `/health` com abas alimentação, treino em casa e caminhada/trilha
- [ ] Vincular refeições que já estão na agenda ao `mealGuide`, sem bloco extra
- [ ] Sugestões opcionais e ajustáveis; sem porção prescrita, sem meta de emagrecimento, sem dieta restritiva e sem registro calórico
- [ ] Primeiras duas semanas: treino na segunda e na quarta; sexta extra só a partir da semana 3 e com confirmação de recuperação
- [ ] Caminhada de terça e sábado não coincide com treino de força
- [ ] Janela de sábado maior que o tempo ativo
- [ ] Treino de peso não substitui o descanso automaticamente
- [ ] `/habits`: checklist do dia e da semana, hábitos aplicáveis e histórico
- [ ] Descanso planejado conta como hábito cumprido; opcional não é obrigação
- [ ] Porcentagem de hábitos separada da conclusão dos blocos

Registro:

- 2026-12-14 — `src/domain/health/health-plan.ts` e `src/domain/habits/habits.ts`; telas em `src/features/health/` e `src/features/habits/`. Verificado em `planner-domain.test.ts`: sexta da semana 3 só vira treino com recuperação confirmada; sem coincidência caminhada × força no seed; sábado 90 min para até 60 ativos; semana de hábitos com 44 aplicáveis; concluir bloco não muda hábitos e vice-versa. Em `planner-ui.test.tsx`: marcar um hábito e um descanso dá 2 de 7 e o progresso da agenda de hoje fica igual.

### Etapa 1.8 — Ajustes locais e portabilidade

Status: feito

Objetivo: fuso, início do programa e cópia JSON do estado local. Google e notificações permanecem indisponíveis de forma honesta.

Critério: importar o JSON restaura as edições. Antes da data de início, a progressão de treino fica só como referência.

Limitações: o JSON é validado com Zod estrito (até 5 MB) e substitui todo o estado local após confirmação; não há mescla. O arquivo exportado não é criptografado. Limpar apaga o IndexedDB e reimporta o seed; a preferência de tema claro/escuro fica no localStorage do MUI e não é apagada.

- [ ] Ajuste de fuso horário
- [ ] Data de início do programa
- [ ] Exportar e importar JSON
- [ ] Google e notificações visíveis como ainda não disponíveis, sem fluxo que pareça conectado
- [ ] Limpar estado local a partir dos ajustes

Registro:

- 2026-12-14 — `src/domain/planner/backup.ts` e `src/features/settings/SettingsPage.tsx`. Verificado em `planner-domain.test.ts`: exportar e importar devolve o mesmo estado (versão editada, exceção, conclusão, hábito e início do programa); arquivo de outro formato, JSON quebrado e ocorrência com chave adulterada são recusados; sem data de início a progressão é `reference`. A tela de Ajustes não tem teste de interface.

### Etapa 1.9 — Fechamento da fase 1

Status: feito

Objetivo: a fase 1 fecha com testes de interface, build e limitações escritas.

Critério: `npm run build` e a suíte de testes verdes. Limitações registradas: fila offline, instalação em aparelho real, servidor, Google e push. Manifest e service worker já estão configurados.

Limitações: ficam fora da fase 1 a fila offline e o indicador de desatualização (fase 2), a instalação testada em aparelho real (fase 2), servidor e sincronização entre aparelhos (fase 3), Google Calendar (fase 4) e push (fase 5). Os testes de interface rodam em jsdom, não em navegador real; não há Playwright nem `test:e2e`. O bundle principal tem ~860 kB (aviso do Vite acima de 500 kB); dividir por rota fica para depois. O chunk do seed saiu do precache do service worker.

- [ ] Testes de interface dos fluxos da fase 1 (hoje, outra data, persistência, editor, hábitos separados)
- [ ] `npm run build`
- [ ] `npm run lint`
- [ ] Anotar neste arquivo o que foi verificado e o que ficou de fora

Registro:

- 2026-12-14 — Dependências novas: `dexie` (spec) e, em dev, `@testing-library/react`, `@testing-library/user-event`, `@testing-library/dom`, `jsdom` e `fake-indexeddb`. `npm test`: 5 arquivos, 61 testes verdes. `npm run lint` sem avisos. `npm run build` passou (precache de 17 entradas, sem `bundled-seed-*.js`). Durante os testes de interface apareceu um bug real: hábitos e fuso liam `event.target` dentro do comando enfileirado e gravavam o valor já revertido pelo React; corrigido lendo o valor na hora do evento.

### Etapa 1.10 — Horário real e recálculo do dia

Status: feito

Objetivo: iniciar ou concluir fora do horário recalcula o resto do dia (pedido do usuário em 2026-12-15, fora da spec original).

Critério: treino iniciado 30 min depois empurra os seguintes até um bloco fixo; almoço atrasado é coberto pelo trabalho, e o trabalho do dia não passa da cota prevista.

Decisões (usuário, 2026-12-15): empurrar os seguintes até o próximo bloco fixo; trabalho conta como cota de horas do dia; reunião, acordar e dormir são fixos, com opção "Horário fixo" no editor.

Limitações: o horário real vale só naquele dia e não muda o template. Concluir sem ter iniciado mantém o horário planejado. Começar antes não puxa os blocos seguintes para mais cedo; a sobra vira tempo livre. Um bloco comum empurrado para dentro de um fixo fica sobreposto, e a sobreposição é listada. Trabalho totalmente absorvido pela cota some da timeline e sai do progresso. A cota só corta; não estica o expediente quando sobra trabalho. A marcação de fixo dos blocos do seed vem do título na adoção (reunião, acordar, dormir, relaxamento).

- [ ] Registro de início e fim reais por ocorrência (`timings`, tabela nova no IndexedDB, versão 2)
- [ ] Recálculo puro (`src/domain/agenda/reflow.ts`): fixo, elástico (trabalho e flexível), cascata e cota de trabalho
- [ ] Iniciar, concluir, desfazer início, desfazer conclusão e pular ajustam o horário real
- [ ] Interface: "Iniciar agora" na timeline e no card Próxima; "Previsto HH:mm–HH:mm" quando o bloco mudou
- [ ] Campo "Horário fixo" no editor; cópia JSON inclui `timings` e `fixed`

Registro:

- 2026-12-15 — Verificado em `src/tests/reflow.test.ts` (treino 30 min atrasado e adiantado, almoço 1 h atrasado com reunião fixa, almoço atrasado e curto encurtando o expediente para 17:30, iniciar outro encerra o anterior, outra segunda não herda, versionar leva o horário real) e em `planner-ui.test.tsx` (iniciar Notícias às 07:45 vira Agora, com "Previsto 08:30–09:00"). `npm test` com 71 testes, `npm run lint` e `npm run build` passaram.

### Etapa 1.11 — Registro ao concluir (alimentação, treino e corrida)

Status: feito

Objetivo: ao concluir uma refeição, um treino ou uma caminhada/corrida, abrir um formulário para registrar o que foi feito (pedido do usuário em 2026-12-15).

Decisão que diverge da spec: `planner.md` diz para não exigir registro calórico, e a etapa 1.7 fechou sem ele. O usuário pediu explicitamente calorias e macros. Ficou assim: registro **opcional** (o modal abre ao concluir e tem "Pular"), totais do dia e da semana **sem metas**, sem objetivo de peso. Fonte dos valores: tabela TACO embutida.

Critério: concluir o café abre o registro; escolher alimento e gramas calcula kcal, proteína, gordura e carboidrato; a Saúde soma o dia. Pular conclui do mesmo jeito.

Limitações: a TACO tem 597 alimentos (6 sem energia publicada ficaram de fora) e não tem pratos prontos de marca nem medidas caseiras; a entrada é em gramas. Valores ficam gravados no registro (mudar a tabela não reescreve o passado). Não há alimento personalizado. Treino parte dos exercícios do guia de força, sem adicionar exercício novo pela tela. Corrida guarda modo (caminhada, trote, corrida), km e minutos; o ritmo é calculado. Não há gráfico de evolução.

Fonte dos dados: TACO 4ª ed. (NEPA/UNICAMP, 2011), reprodução permitida com citação; extraída do pacote `taco-br-mcp` 0.2.0 (MIT) para `src/data/taco-foods.json`, só nome, categoria, kcal, proteína, lipídios e carboidrato por 100 g. A fonte aparece no modal.

- [ ] Registro por ocorrência (`activityLogs`, IndexedDB versão 3, cópia JSON validada)
- [ ] Modal ao concluir com Pular; botão "Registrar" / "Ver registro" no item concluído; apagar registro
- [ ] Refeição: busca na TACO sem acento, gramas, kcal e macros por item e total
- [ ] Treino: exercícios do guia com séries, repetições/tempo e carga opcional
- [ ] Corrida: modo, km, duração e ritmo
- [ ] Saúde: totais de hoje e da semana (sem metas), últimos treinos, km da semana e últimas saídas

Registro:

- 2026-12-15 — Domínio em `src/domain/health/activity-log.ts`; modal em `src/features/health/ActivityLogDialog.tsx`. Verificado em `src/tests/activity-log.test.ts` (50 g de pão francês = 150 kcal, P 4 g, G 1,6 g, C 29,3 g; soma do dia; ritmo 3,2 km em 24 min = 7:30/km; valores inválidos recusados; versionar o bloco e a cópia JSON preservam o registro) e em `planner-ui.test.tsx` (concluir o café abre o modal, buscar "pao frances", 50 g, salvar, a Saúde mostra "Hoje: 150 kcal · Proteína 4 g"; pular conclui e deixa "Registrar"). `npm test` com 77 testes, lint e build passaram; a tabela fica num chunk de 67 kB carregado sob demanda e entra no precache.

- 2026-12-15 — Saúde reorganizada a pedido: alimentação mostra o registrado de hoje separado por refeição (itens e subtotal de cada uma) e o total do dia no fim, sem semana. Treino e corrida ganharam totais de hoje, da semana e do mês (treinos, exercícios e séries; km, minutos e saídas). Mês = mês civil da data de hoje. Verificado com `npm test` (77), lint e build.

### Etapa 1.12 — Cadastro de categorias

Status: feito

Objetivo: categorias editáveis e personalizadas, em Ajustes → Cadastros (pedido do usuário em 2026-12-15, enquanto a API Laravel é feita).

Decisões (usuário, 2026-12-15): só categorias nesta etapa (atividades, exercícios, alimentos e hábitos ficam para depois); atividade, quando vier, só preenche o bloco ao criar; cadastros ficam dentro de Ajustes.

Modelo: o bloco ganha `categoryRef` (a categoria escolhida); `category` passa a guardar o comportamento (trabalho, refeição, força, cardio, descanso ou comum), que é o que as regras leem. As 9 padrão sempre existem: nome, cor e ícone editáveis, comportamento fixo, sem remoção. As criadas têm comportamento escolhido; removê-las arquiva se estiverem em uso, apaga se não.

Limitações: mudar nome ou comportamento atualiza todos os blocos que usam a categoria, inclusive datas passadas, e marca esses blocos como editados (a reimportação do seed deixa de atualizá-los). Cor personalizada vale igual no claro e no escuro; sem cor, a padrão segue o tema. Ícones vêm de uma lista fixa de 18.

- [ ] Domínio `src/domain/routine/categories.ts`, tabela `categories` (IndexedDB versão 4) e cópia JSON
- [ ] Tela `/settings/categories`: criar, editar (nome, cor, ícone, comportamento), remover/arquivar e restaurar
- [ ] Editor de rotina escolhe entre as categorias ativas; chip e borda da agenda usam nome, cor e ícone do cadastro

Registro:

- 2026-12-15 — Verificado em `src/tests/categories.test.ts` (catálogo com 9 padrão, nome repetido e cor inválida recusados, comportamento da criada muda a regra do bloco, padrão não muda comportamento nem é removida, arquivar × apagar, cópia JSON) e em `planner-ui.test.tsx` (criar "Natação" e renomear "Trabalho" para "Serviço"; a agenda de hoje mostra "Serviço"). `npm test` com 84 testes, lint e build passaram. A pasta `backend/` foi removida do repositório pelo usuário.

### Etapa 1.13 — Menus da barra

Status: feito

Objetivo: barra com Início, Rotina, Hábitos e Config. Início, Rotina e Config abrem drawer separado por seção.

Limitações: a barra inferior tem só Início, Rotina, Hábitos e Config e vale no celular e no desktop. O hambúrguer fica fixo no canto superior esquerdo e abre, pela esquerda, os itens da aba atual. O mês mostra o calendário e o progresso de cada dia. Em Config, cadastrar só lista Categorias.

- [ ] Drawer de Início: Hoje, Semana, Mês e Rotina
- [ ] Calendário do mês em `/month`
- [ ] Drawer de Rotina: Alimentos, Treino, Caminhada e Trilha
- [ ] Drawer de Config: Editar, Cadastrar e Apagar

Registro:

- 2026-12-15 — Barra com quatro entradas. Início abre Hoje, Semana, Mês e Rotina; Rotina abre Alimentos, Treino, Caminhada e Trilha; Hábitos segue direto; Config separa Editar (perfil), Cadastrar (categorias) e Apagar (limpar dados). Verificado em `planner-ui.test.tsx` (abrir o mês, a trilha e as três seções de Config). `npm test` com 89 testes e `npm run lint` passaram. A captura no navegador não completou: a ferramenta de snapshot falhou depois da aba abrir em Hoje.
- 2026-12-15 — A barra só troca de área. O hambúrguer fixo no canto superior esquerdo abre o drawer lateral da aba atual: Início (Hoje, Semana, Mês, Rotina), Rotina (Alimentos, Treino, Caminhada, Trilha), Hábitos e Config (Editar, Cadastrar, Apagar). Verificado em `planner-ui.test.tsx`.

## Fase 2 — PWA e offline

Status: em andamento

A configuração do Vite foi adiantada a pedido, com a fase 1 ainda aberta. Fila offline e teste em aparelho real continuam pendentes.

Critério: app shell abre offline com o último snapshot. Instalação em aparelho real só entra como verificada se o teste tiver sido feito nesse aparelho.

- [ ] Manifest (`name`, `short_name`, `id`, `start_url`, `scope`, `display: standalone`, `theme_color`, ícones 192/512 e maskable)
- [ ] Service worker, app shell e assets versionados; aviso de atualização sem perder fila offline
- [ ] Fila local e indicador de offline / última atualização
- [ ] Fallback de navegação para `index.html`, exceto `/api/*` quando a API existir
- [ ] Não colocar agenda pessoal nem token em cache público do service worker
- [ ] Testar instalação; não afirmar iPhone real se a verificação foi só emulador

Registro:

- 2026-12-14 — `vite-plugin-pwa` 2 no Vite 8. Manifest "Meu Planner", ícones 192/512 e maskable, `theme_color` `#1B4F72`. O service worker faz precache só do app shell, envia a navegação para `index.html` e deixa `/api` de fora. Não há cache de runtime. O aviso "Uma nova versão está pronta" só aparece quando existe atualização; a fila offline ainda não existe, então o que se evita hoje é o reload automático. Verificado no Chrome via `vite preview`: manifest, `sw.js` ativado, tema escuro troca o fundo, aviso ausente na primeira abertura. Instalação no iPhone ou Android não foi feita em aparelho real. No `npm run dev` o service worker fica desligado.

## Fase 3 — PHP/MySQL e sincronização

Status: em andamento (iniciada a pedido em 2026-12-15, com a fase 2 ainda aberta)

Detalhar em subtarefas só quando a fase 2 estiver `feito`. Sem Google e sem push nesta fase.

Decisões (usuário, 2026-12-15): Slim 4 + PDO sem ORM; usuário criado só por `bin/create-user.php`, sem cadastro público; detalhes dos registros em JSON; schema completo desde já. Sessão por token aleatório guardado como SHA-256, servindo cookie HttpOnly (site) e Bearer (app nativo futuro).

Registro:

- 2026-12-15 — `backend/` com Slim 4, migrations `001_identity.sql` (usuários, sessões, tentativas de login) e `002_planner.sql` (configurações, catálogos, templates com vigência e `version`, exceções, ocorrências, horários reais, registros de atividade, hábitos, recuperação e opcionais), `bin/migrate.php`, `bin/create-user.php`, `POST /api/auth/login`, `GET /api/me`, `POST /api/auth/logout` e `GET /api/health`. Proxy `/api` no Vite. Verificado com PHPUnit: 11 testes de API em memória (cookie HttpOnly/Secure/SameSite, resposta igual para senha errada e email inexistente, bloqueio após 5 falhas e liberação após 15 min, CSRF no logout, rotação do CSRF no `/me`, Bearer para app nativo, expiração em 30 dias, origem estrangeira recusada, 404 em JSON). O teste de integração com MariaDB foi pulado: o servidor local está parado e subir pede sudo. Endpoints de dados e sincronização ainda não existem; o front não chama a API.
- 2026-12-15 — Decisão do usuário: a API definitiva será em Laravel, num repositório separado, hospedada na Hostinger. Spec em [planner-laravel.md](planner-laravel.md). O `backend/` Slim fica como protótipo de referência (schema e cenários de teste) e será aposentado quando a Fase A do Laravel estiver no ar.

Critério: celular e computador veem a mesma agenda e o mesmo histórico depois da sincronização. Conflito de edição de template não é last-write-wins silencioso.

- [ ] Verificar hospedagem (HTTPS, PHP, MySQL, cron, Composer, chamadas HTTPS externas)
- [ ] Login por e-mail e senha, cadastro público em `/register`, além do Google, e tela `/login`
- [ ] Documento do planner por usuário (`GET/PUT/DELETE /api/planner`) com versão
- [ ] Migrations do domínio relacional, sessão HttpOnly e os demais endpoints da seção 10 de `planner.md`
- [ ] Repositório remoto com conflito fino por registro (hoje o conflito é do documento inteiro)
- [ ] Cópia única do IndexedDB quando a conta ainda não tem planner
- [ ] Conclusão offline reenviada na reconexão, sem duplicar
- [ ] Deploy do build Vite junto da API
- [ ] Testar persistência, autorização e recuperação de rede em aparelho real
- [ ] `.env.example` só com placeholders; segredos fora do Git e da raiz pública

Registro:

- 2026-12-15 — Cadastro público em `POST /api/auth/register` e tela `/register`. Criar a conta devolve o JWT e entra direto. E-mail repetido responde 422. O login ganhou o botão Criar conta.
- 2026-12-15 — A conta passa a ser a fonte da agenda. `POST /api/auth/login` (e-mail e senha, mínimo 10 caracteres) devolve o mesmo JWT do Google. `planner_documents` guarda o estado do planner por usuário, com `version`; versão antiga responde 409. O front exige login, grava o JWT na sessão da aba e lê/grava o documento em vez de reaplicar o seed quando ele já existe. Config ganhou Cadastros (hábitos, refeições do guia e exercícios). Verificado com `phpunit --filter PlannerDocumentTest` (3) no MySQL `my_schedule_test` — o PHP local não tem driver SQLite — e com `npm test` (94), `npm run lint` e `tsc -b`. A migração rodou no banco `my-schedule`. A primeira conta vazia copia o IndexedDB deste aparelho uma vez. Ainda não há fila offline: sem rede o app pede login de novo. Google Calendar continua fora da timeline. O PHP local não tem driver SQLite, então o teste da API rodou no MySQL `my_schedule_test`.

## Fase 4 — Google Calendar somente leitura

Status: pendente

Detalhar em subtarefas só quando a fase 3 estiver `feito`.

Critério: evento confirmado com horário ocupa a timeline; rotina substituída não vira falha; dia inteiro não bloqueia por padrão; falha ou revogação mantém a rotina usável.

- [ ] OAuth Authorization Code, `state` conferido, redirect exato, escopo só leitura
- [ ] Conectar, desconectar e revogar; em 401 persistente, apagar credencial inválida
- [ ] Seleção de calendários
- [ ] Cache de janela móvel, sync manual e preservação do cache quando a resposta falha
- [ ] Refresh token criptografado só no servidor
- [ ] `mergeCalendar`: cobertura total, cobertura parcial com um único checkbox, dia inteiro no cabeçalho, cancelamento devolve a rotina e preserva conclusão
- [ ] Eventos Google sobrepostos aparecem juntos, sem escolher um no lugar do outro
- [ ] Testes de colisão, cancelamento e falha de sync
- [ ] Cron de sync só se a hospedagem oferecer precisão adequada; não prometer instante zero

Registro:

## Fase 5 — Notificações

Status: pendente

Detalhar em subtarefas só quando a fase 4 estiver `feito`.

Critério: tarefa concluída, pulada ou substituída antes do disparo não gera push. Permissão negada deixa o app usável.

- [ ] Inscrição Web Push sob gesto do usuário, não no primeiro carregamento
- [ ] VAPID e subscriptions no backend
- [ ] Jobs com deduplicação `occurrenceKey + effectiveStart + lead + subscriptionId`
- [ ] Cancelar job se feito, pulado, substituído, cancelado ou desativado
- [ ] Cron envia vencidos; não usar `setTimeout` como agendador com o app fechado
- [ ] Horário silencioso, categorias e opção de ocultar título
- [ ] Endpoint 404/410 remove a inscrição
- [ ] Testar app aberto, app fechado, permissão negada e iPhone instalado quando houver aparelho e infraestrutura

Registro:
