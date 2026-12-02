<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings for component 'attendance', language 'pt_br'
 *
 * @package   mod_attendance
 * @copyright  2011 Artem Andreev <andreev.artem@gmail.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['Aacronym'] = 'Au';
$string['Afull'] = 'Ausente';
$string['Eacronym'] = 'Di';
$string['Efull'] = 'Dispensado';
$string['Lacronym'] = 'At';
$string['Lfull'] = 'Atrasado';
$string['Pacronym'] = 'Pr';
$string['Pfull'] = 'Presente';
$string['absenteereport'] = 'Relatório de ausência';
$string['acronym'] = 'Acrônimo';
$string['add'] = 'Adicionar';
$string['addedrecip'] = 'Adicionou {$a} novo destinatário';
$string['addedrecips'] = 'Adicionou {$a} novos destinatários';
$string['addmultiplesessions'] = 'Múltiplas sessões';
$string['addsession'] = 'Adicionar sessão';
$string['adduser'] = 'Adicionar usuário';
$string['addwarning'] = 'Adicionar aviso';
$string['all'] = 'Todas';
$string['allcourses'] = 'Todos os cursos';
$string['allfieldsrequired'] = 'A mensagem não pode estar vazia.';
$string['allowupdatestatus'] = 'Permitir que os estudantes atualizem a própria frequência';
$string['allowupdatestatus_desc'] = 'Se marcada, os estudantes poderão atualizar sua frequência em uma sessão depois de já terem relatado a presença.';
$string['allowupdatestatus_help'] = 'Se marcada, os estudantes poderão atualizar sua frequência em uma sessão depois de já terem relatado a presença.';
$string['allpast'] = 'Todas as anteriores';
$string['allsessions'] = 'Todas as sessões';
$string['allsessionstotals'] = 'Total de sessões selecionadas';
$string['attendance:addinstance'] = 'Adicionar uma nova atividade de presença';
$string['attendance:canbelisted'] = 'Aparece na lista';
$string['attendance:changeattendances'] = 'Alterando Presenças';
$string['attendance:changepreferences'] = 'Alterando Preferências';
$string['attendance:export'] = 'Exportar Relatórios';
$string['attendance:import'] = 'Importar sessões de arquivo (csv)';
$string['attendance:manageattendances'] = 'Gerenciar Presenças';
$string['attendance:managetemporaryusers'] = 'Gerenciar usuários temporários';
$string['attendance:manualautomark'] = 'Permitir processo de marcação automática manual';
$string['attendance:takeattendances'] = 'Obtendo Presenças';
$string['attendance:view'] = 'Visualizando Presenças';
$string['attendance:viewreports'] = 'Visualizando Relatórios';
$string['attendance:viewsummaryreports'] = 'Visualizar relatórios de resumo do curso';
$string['attendance:warningemails'] = 'Pode ser inscrito em emails com usuários ausentes';
$string['attendance_already_submitted'] = 'Sua frequência já foi registrada.';
$string['attendance_no_status'] = 'Nenhum status válido estava disponível - você pode ser tarde demais para registrar a participação.';
$string['attendancedata'] = 'Dados de frequência';
$string['attendancefile'] = 'Arquivo de frequência (formato csv)';
$string['attendancefile_help'] = 'O arquivo deve ser um arquivo CSV com uma linha de cabeçalho e campos para identificar o usuário e o tempo de atendimento foi registrado, por exemplo (e-mail, scantime) ou (nome de usuário, hora)';
$string['attendancegrade'] = 'Nota de presença';
$string['attendancenotset'] = 'Você precisa selecionar uma opção para a frequência';
$string['attendancenotstarted'] = 'Frequência ainda não foi iniciada para este curso';
$string['attendancepercent'] = 'Percentual de presença';
$string['attendancereport'] = 'Frequência';
$string['attendanceslogged'] = 'Frequências registradas';
$string['attendancestaken'] = 'Registrar frequências';
$string['attendancesuccess'] = 'Frequência registrada com sucesso';
$string['attendanceupdated'] = 'Frequência atualizada com sucesso';
$string['attendanceuserreport'] = 'Relatório de Frequência';
$string['attforblockdirstillexists'] = 'O antigo diretório mod/attforblock ainda existe: você deve excluir esse diretório no seu servidor antes de realizar esta atualização.';
$string['attrecords'] = 'Registros de presença';
$string['autoassignstatus'] = 'Selecionar automaticamente o nível mais alto disponível.';
$string['autoassignstatus_help'] = 'Se esta opção for selecionada, os estudantes receberão automaticamente a nota mais alta disponível.';
$string['automark'] = 'Marcação automática';
$string['automark_help'] = 'Permite que a marcação seja concluída automaticamente.
Se "Sim" os estudantes serão automaticamente marcados, dependendo do seu primeiro acesso ao curso.
Se "Definir não marcado no final da sessão", qualquer estudante que não tenha marcado a sua presença será definido com o status desmarcado selecionado.';
$string['automarkall'] = 'Sim';
$string['automarkclose'] = 'Definir desmarcado no final da sessão';
$string['automarkingcomplete'] = 'Marcação automática completa';
$string['automarkingnotavailableyet'] = 'Esta sessão ainda não terminou e está usando marcação automática ao fechar.';
$string['automarkingnotenabled'] = 'Marcação automática não habilitada nesta sessão';
$string['automarktask'] = 'Verificar se há sessões de frequência que exigem marcação automática';
$string['automarkuseempty'] = 'Manejo da disponibilidade de status de marcação automática';
$string['automarkuseempty_desc'] = 'Se marcado, itens de status que têm uma configuração "disponível para" vazia/não definida serão permitidos durante a marcação automática';
$string['autorecorded'] = 'Sistema automático gravado';
$string['availability'] = 'Disponibilidade de marcação automática';
$string['availability_help'] = 'Restringir a disponibilidade deste status. <br> Se a opção "Limitado" for selecionada, informe o número de minutos em que este status estará disponível após o início da sessão. Isso se aplica quando os estudantes registram sua própria presença.';
$string['availabilityalways'] = 'Sempre';
$string['availabilitylimitedtime'] = 'Tempo limitado';
$string['availabilityno'] = 'Não';
$string['availablebeforesession'] = 'Disponível antes do início da sessão';
$string['availablebeforesession_help'] = 'Quando os estudantes estiverem registrando sua própria presença, permitir que essa opção seja escolhida antes do início da sessão.';
$string['averageattendance'] = 'Frequência média';
$string['averageattendancegraded'] = 'Frequência média';
$string['backtoparticipants'] = 'Voltar para a lista de participantes';
$string['below'] = 'Abaixo de {$a}%';
$string['calendarevent'] = 'Criar um evento de calendário para sessão';
$string['calendarevent_help'] = 'Se habilitado, um evento de calendário será criado para esta sessão.
Se desabilitado, qualquer evento de calendário existente para esta sessão será excluído.';
$string['caleventcreated'] = 'Evento de calendário para sessão criado com sucesso';
$string['caleventdeleted'] = 'Evento de calendário para sessão excluído com sucesso';
$string['calshow'] = 'Escolher data';
$string['cannottakeforgroup'] = 'Você não pode registrar a presença para o grupo "{$a}"';
$string['cannottakethisgroup'] = 'Você não faz parte do grupo do curso ao qual esta sessão de presença se refere, sua presença não foi registrada.';
$string['cantaddstatus'] = 'Você deve definir um acrônimo e uma descrição ao adicionar um novo status.';
$string['canthidestatus'] = 'Você não pode ocultar este status porque ele já está em uso nesta atividade de presença';
$string['categoryreport'] = 'Relatório da categoria do curso';
$string['changeattendance'] = 'Alterar frequência';
$string['changeduration'] = 'Alterar duração';
$string['changesession'] = 'Alterar sessão';
$string['checkweekdays'] = 'Selecione as semanas que se enquadram dentro do seu intervalo de datas da sessão selecionada.';
$string['closed'] = 'Esta sessão não está disponível para automarcação';
$string['column'] = 'coluna';
$string['columnmap'] = 'Mapeamento de coluna';
$string['columnmap_help'] = 'Para cada um dos campos mostrados, selecione a coluna correspondente no arquivo csv.';
$string['columns'] = 'colunas';
$string['commonsession'] = 'Todos os estudantes';
$string['commonsessions'] = 'Todos os estudantes';
$string['confirm'] = 'Confirmar';
$string['confirmcolumnmappings'] = 'Confirmar o mapeamento das colunas';
$string['confirmdeletehiddensessions'] = 'Tem certeza de que deseja excluir {$a->count} sessões agendadas antes da data de início do curso ({$a->date})?';
$string['confirmdeleteuser'] = 'Tem certeza de que deseja excluir o usuário \'{$a->fullname}\' ({$a->email})?<br/> Todos os seus registros de frequência serão excluídos permanentemente .';
$string['copyfrom'] = 'Copiar dados de frequência de';
$string['countofselected'] = 'Contagem da seleção';
$string['course'] = 'Curso';
$string['coursemessage'] = 'Mensagem para os usuários do curso';
$string['courseshortname'] = 'Nome breve do curso';
$string['coursesummary'] = 'Relatório de resumo do curso';
$string['createmultiplesessions'] = 'Criar várias sessões';
$string['createmultiplesessions_help'] = 'Esta função permite criar várias sessões em uma etapa simples.
As sessões começam na Data da sessão e continuam até a data de \'Repetir até\'.

  * <strong>Repetir</strong>: Selecione os dias da semana em que sua turma se reunirá (por exemplo, Segunda/Quarta/Sexta-feira).
  * <strong>Repetir a cada</strong>: Isso permite uma configuração de frequência. Se sua turma se reunirá todas as semanas, selecione 1; se ele se reunirá a cada duas semanas, selecione 2; a cada 3 semanas, selecione 3, etc.
  * <strong>Repetir até</strong>: Selecione o último dia de aula (último dia em que deseja registrar a frequência).';
$string['createonesession'] = 'Criar uma sessão para o curso';
$string['csvdelimiter'] = 'Delimitador CSV';
$string['currentlyselectedusers'] = 'Usuários atualmente selecionados';
$string['customexportfields'] = 'Exportar campos de perfil de usuário personalizados';
$string['customexportfields_help'] = 'Campos de perfil personalizados extras do usuário para expor no relatório de exportação.';
$string['customfields'] = 'Campos personalizados de sessão';
$string['date'] = 'Data';
$string['days'] = 'Dias';
$string['defaultdisplaymode'] = 'Modo de visualização padrão';
$string['defaults'] = 'Padrões';
$string['defaultsessionsettings'] = 'Configurações de sessão padrão';
$string['defaultsessionsettings_help'] = 'Essas configurações definem os padrões para todas as novas sessões';
$string['defaultsettings'] = 'Configurações padrão de frequência';
$string['defaultsettings_help'] = 'Essas configurações definem os padrões para todas as novas frequências';
$string['defaultstatus'] = 'Conjunto de status padrão';
$string['defaultsubnet'] = 'Endereço de rede padrão';
$string['defaultsubnet_help'] = 'A gravação de presença pode ser restrita a sub-redes específicas, especificando uma lista separada por vírgulas de endereços IP parciais ou completos. Este é o valor padrão usado ao criar novas sessões.';
$string['defaultview'] = 'Visualização padrão no login';
$string['defaultview_desc'] = 'Esta é a visualização padrão mostrada aos professores no primeiro login.';
$string['defaultwarnings'] = 'Conjunto de aviso padrão';
$string['defaultwarningsettings'] = 'Configurações de aviso padrão';
$string['defaultwarningsettings_help'] = 'Essas configurações definem os padrões para todos os avisos novos';
$string['delete'] = 'Excluir';
$string['deletecheckfull'] = 'Tem certeza de que deseja excluir completamente {$a}, incluindo todos os dados de usuário?';
$string['deletedgroup'] = 'O grupo associado a esta sessão foi excluído';
$string['deletehiddensessions'] = 'Excluir todas as sessões ocultas';
$string['deletelogs'] = 'Excluir registros de presença';
$string['deleteselected'] = 'Excluir selecionado';
$string['deletesession'] = 'Excluir sessão';
$string['deletesessions'] = 'Excluir todas as sessões';
$string['deleteuser'] = 'Excluir usuário';
$string['deletewarningconfirm'] = 'Tem certeza de que deseja excluir esse aviso?';
$string['deletingsession'] = 'Excluindo sessão para o curso';
$string['deletingstatus'] = 'Excluindo status para o curso';
$string['description'] = 'Descrição';
$string['display'] = 'Exibir';
$string['displaymode'] = 'Modo de exibição';
$string['donotusepaging'] = 'Não utilizar paginação';
$string['downloadexcel'] = 'Download no formato Excel';
$string['downloadooo'] = 'Download no formato OpenOffice';
$string['downloadtext'] = 'Download no formato de texto';
$string['duration'] = 'Duração';
$string['editsession'] = 'Editar Sessão';
$string['edituser'] = 'Editar usuário';
$string['emailcontent'] = 'Conteúdo de e-mail';
$string['emailcontent_default'] = 'Olá %userfirstname%,
Sua frequência em %coursename% %attendancename% está abaixo de %warningpercent% e atualmente é de %percent% - esperamos que você esteja bem!

Para aproveitar ao máximo este curso você deve melhorar sua frequência, entre em contato se precisar de mais suporte.';
$string['emailcontent_help'] = 'Quando um aviso é enviado para um estudante, ele leva o conteúdo do e-mail deste campo. Os seguintes caracteres curinga podem ser usados:
<ul>
    <li>%coursename%</li>
    <li>% userfirstname%</li>
    <li>%userlastname%</li>
    <li>%userid%</li>
    <li>%warningpercent%</li>
    <li>%attendancename%</li>
    <li>%cmid%</li>
    <li>%numtakensessions%</li>
    <li>%points%</li>
    <li>%maxpoints%</li>
    <li>%percent%</li>
</ul>';
$string['emailsubject'] = 'Assunto do e-mail';
$string['emailsubject_default'] = 'Aviso de presença';
$string['emailsubject_help'] = 'Quando um aviso é enviado para um estudante, o assunto do e-mail utiliza este campo.';
$string['emailuser'] = 'Usuário de e-mail';
$string['emailuser_help'] = 'Se marcado, um aviso será enviado ao estudante.';
$string['emptyacronym'] = 'Siglas em branco não são permitidas. Registro de status não foi atualizado.';
$string['emptydescription'] = 'Descrições vazias não são permitidas. Registro não atualizado.';
$string['enablecalendar'] = 'Criar eventos de calendário';
$string['enablecalendar_desc'] = 'Se habilitado, um evento de calendário será criado para cada sessão de frequência. Depois de alterar essa configuração, você deve executar a redefinição do relatório de calendário.';
$string['enablewarnings'] = 'Habilitar avisos';
$string['enablewarnings_desc'] = 'Isso permite que um conjunto de alerta seja definido para uma presença e notificações por e-mail sejam enviadas aos usuários quando a presença cair abaixo do limite configurado. <br/><strong>AVISO: Este é um novo recurso e não foi testado extensivamente. Use por sua própria conta e risco e forneça feedback nos fóruns do moodle se achar que funciona bem.</strong>';
$string['encoding'] = 'Codificação';
$string['encoding_help'] = 'Isso se refere ao tipo de codificação de código de barras usado no cartão de identificação do estudante. Os tipos de esquemas de codificação de código de barras mais comuns incluem Code-39, Code-128 e UPC-A.';
$string['endofperiod'] = 'Término do período';
$string['endtime'] = 'Horário final da sessão';
$string['enrolmentend'] = 'Inscrição de usuários termina {$a}';
$string['enrolmentstart'] = 'Inscrição de usuários inicia {$a}';
$string['enrolmentsuspended'] = 'Inscrições suspensas';
$string['enterpassword'] = 'Digite a senha';
$string['error:coursehasnoattendance'] = 'O curso com o nome breve {$a} não tem atividades de frequência.';
$string['error:coursenotfound'] = 'O curso com o nome breve {$a} não pode ser encontrado.';
$string['error:qrcode'] = 'Permitir que os estudantes registrem sua própria frequência deve estar habilitado para usar o QR code! Ignorando.';
$string['error:sessioncourseinvalid'] = 'O curso da sessão é invalido! Pulando.';
$string['error:sessiondateinvalid'] = 'A data da sessão é invalida! Pulando.';
$string['error:sessionendinvalid'] = 'O horário de término da sessão é inválido! Ignorando.';
$string['error:sessionstartinvalid'] = 'O horário de início da sessão é inválido! Ignorando.';
$string['error:statusnotfound'] = 'Usuário: {$a->extuser} tem um valor de status que não foi encontrado: {$a->status}';
$string['error:timenotreadable'] = 'Usuário: {$a->extuser} tem um horário de escaneamento que não pôde ser convertido por strtotime: {$a->scantime}';
$string['error:userduplicate'] = 'O usuário {$a} foi encontrado duas vezes na importação. Por favor, inclua apenas um registro por usuário.';
$string['error:usernotfound'] = 'Um usuário com o {$a->userfield} definido para {$a->extuser} não pôde ser encontrado neste curso';
$string['errorgroupsnotselected'] = 'Selecione um ou mais grupos';
$string['errorinaddingsession'] = 'Erro ao adicionar sessão';
$string['erroringeneratingsessions'] = 'Erro ao gerar sessões';
$string['eventdurationupdated'] = 'Duração da sessão atualizada';
$string['eventreportviewed'] = 'Relatório de frequência foi visualizado';
$string['eventscreated'] = 'Eventos de calendário criados';
$string['eventsdeleted'] = 'Eventos de calendário excluídos';
$string['eventsessionadded'] = 'Sessão adicionada';
$string['eventsessiondeleted'] = 'Sessão removida';
$string['eventsessionipshared'] = 'Conflito de IP na marcação automática de presença';
$string['eventsessionsimported'] = 'Sessões importadas';
$string['eventsessionupdated'] = 'Sessão atualizada';
$string['eventstatusadded'] = 'Status adicionado';
$string['eventstatusupdated'] = 'Status alterado';
$string['eventstudentattendancesessionsupdated'] = 'Relatório de sessão atualizado';
$string['eventstudentattendancesessionsviewed'] = 'Relatório de sessão visualizado';
$string['eventtaken'] = 'Presença registrada';
$string['eventtakenbystudent'] = 'Presença registrada por estudante';
$string['export'] = 'Exportar';
$string['extrarestrictions'] = 'Restrições extras';
$string['formattexttype'] = 'Formatação';
$string['from'] = 'De:';
$string['gradebookexplanation'] = 'Nota no livro de notas';
$string['gradebookexplanation_help'] = 'O módulo de Presença mostra sua nota de presença atual baseada no número de pontos que você ganhou e o número total de pontos que poderiam ter sido ganhos até agora; ele não inclui aulas futuras. No livro de notas, sua nota de presença é baseada na percentagem da sua presença atual e o número de pontos que poderiam ser ganhos ao longo de todo o período do curso, incluindo aulas futuras. Deste modo, suas notas de presença mostradas no módulo de Presença e no livro de notas podem não ser o mesmo número de pontos, mas eles são a mesma percentagem.

Por exemplo, se você ganhou 8 de 10 pontos até agora (80% de presença) e a presença para todo o curso é de 50 pontos, o módulo de Presença mostrará 8/10 e o livro de notas mostrará 40/50. Você ainda não ganhou 40 pontos, mas 40 é o valor equivalente de pontos para a sua percentagem atual de presença de 80%. Os pontos que você ganhou no módulo de Presença nunca podem diminuir, pois ela é baseada apenas na presença registrada até o momento; no entanto, os pontos de presença mostrados no livro de notas podem aumentar ou diminuir baseada na sua futura frequência, pois ela é calculada tomando em conta toda a duração do curso.';
$string['graded'] = 'Sessões avaliadas';
$string['gridcolumns'] = 'Colunas da grade';
$string['group'] = 'Grupo';
$string['groups'] = 'Grupos';
$string['groupsession'] = 'Grupo de estudantes';
$string['groupsessionsby'] = 'Agrupar sessões por';
$string['hiddensessions'] = 'Sessões ocultas';
$string['hiddensessions_help'] = 'Sessões deixam de ser visíveis se sua data é anterior à data de início do curso. Altere a data de início do curso e as sessões ocultas serão apresentadas.

Você pode usar esta funcionalidade para ocultar sessões antigas em vez de excluí-las. Somente sessões visíveis são usadas no Livro de Notas.';
$string['hiddensessionsdeleted'] = 'Todas sessões ocultas foram excluídas.';
$string['hideextrauserdetails'] = 'Ocultar detalhes extras do usuário';
$string['hidensessiondetails'] = 'Detalhes de seção oculta';
$string['identifyby'] = 'Identificar estudante por';
$string['import'] = 'Importar';
$string['importfile'] = 'Importar arquivo';
$string['importfile_help'] = 'O arquivo CSV deve conter um cabeçalho e campos para identificar os grupos, o horário e as datas das sessões a serem criadas.<br/> A próxima página após o envio do arquivo mostrará exemplos de todos os campos que você pode mapear para seus próprios campos.<br/>Exemplo:<br/>grupos;datasesao;de;para<br/>grupoA:05-10-2022;13:00;14:00<br/>grupoB;05-10-2022;14:00;15:00';
$string['importsessions'] = 'Importar';
$string['importstatus'] = 'Campo de status';
$string['importstatus_help'] = 'Isso permite que um valor de status seja incluído na importação - por exemplo, valores como P, L ou A';
$string['includeabsentee'] = 'Incluir sessão ao calcular o relatório de faltas';
$string['includeabsentee_help'] = 'Se marcado, esta sessão será incluída nos cálculos do relatório de faltas.';
$string['includeall'] = 'Selecionar todas as sessões';
$string['includedescription'] = 'Incluir descrição da sessão';
$string['includenottaken'] = 'Incluir sessões não realizadas';
$string['includeqrcode'] = 'Incluir QR code';
$string['includeremarks'] = 'Incluir observações';
$string['incorrectpassword'] = 'Você digitou uma senha incorreta e sua presença não foi registrada, por favor, digite a senha correta.';
$string['incorrectpasswordshort'] = 'Senha incorreta, frequência não registrada.';
$string['indetail'] = 'Em detalhe...';
$string['indicator:cognitivedepth'] = 'Presença cognitiva';
$string['indicator:cognitivedepth_help'] = 'Este indicador baseia-se na profundidade cognitiva alcançada pelo estudante em uma atividade de frequência.';
$string['indicator:cognitivedepthdef'] = 'Presença cognitiva';
$string['indicator:cognitivedepthdef_help'] = 'O participante atingiu esta porcentagem de engajamento cognitivo oferecido pela Presença durante este intervalo de análise (Níveis = Sem visualização, Visualização)';
$string['indicator:cognitivedepthdef_link'] = 'Learning_analytics_indicators#Cognitive_depth';
$string['indicator:socialbreadth'] = 'Frequência social';
$string['indicator:socialbreadth_help'] = 'Este indicador baseia-se na amplitude social alcançada pelo estudante em uma atividade de frequência.';
$string['indicator:socialbreadthdef'] = 'Presença social';
$string['indicator:socialbreadthdef_help'] = 'O participante atingiu esta porcentagem de engajamento social oferecido pela Presença durante este intervalo de análise (Níveis = Sem participação, Participante sozinho)';
$string['indicator:socialbreadthdef_link'] = 'Learning_analytics_indicators#Social_breadth';
$string['invalidaction'] = 'Você deve selecionar uma ação';
$string['invalidemails'] = 'Você deve especificar endereços de contas de usuário existentes, não pôde encontrar: {$a}';
$string['invalidimportfile'] = 'O formato do arquivo é inválido.';
$string['invalidsessionenddate'] = 'Esta data não pode ser anterior à data de início da sessão';
$string['invalidsessionendtime'] = 'O tempo final deve ser maior que o tempo inicial';
$string['invalidstatus'] = 'Você selecionou um status inválido. Por favor, tente novamente';
$string['iptimemissing'] = 'Minutos inválidos para liberação';
$string['jumpto'] = 'Pular para';
$string['keepsearching'] = 'Continuar procurando';
$string['lasttaken'] = 'Últimas presenças registradas';
$string['manualtriggerauto'] = 'Acionar marcação automática manualmente';
$string['marksessionimportcsvhelp'] = 'Este formulário permite que você envie um arquivo csv contendo um identificador de usuário e um status - o campo de status pode ser a sigla do status ou o horário em que a presença foi registrada para aquele usuário. Se um valor de tempo for passado, tentará atribuir o valor de status com a maior nota disponível naquele momento.';
$string['maxpossible'] = 'Máximo possível';
$string['maxpossible_help'] = 'Mostra a pontuação que cada usuário pode alcançar se receberem o máximo de pontos em cada sessão ainda não tomada (passado e futuro):
<ul>
     <li><strong>Pontos</strong>: pontos máximos que cada usuário pode alcançar em todas as sessões.</li>
     <li><strong>Porcentagem</strong>: porcentagem máxima que cada usuário pode alcançar em todas as sessões.</li>
</ul>';
$string['maxpossiblepercentage'] = 'Porcentagem possível máxima';
$string['maxpossiblepoints'] = 'Pontos possíveis máximos';
$string['maxwarn'] = 'Número máximo de avisos de e-mail';
$string['maxwarn_help'] = 'Número máximo de vezes que um aviso deve ser enviado (apenas um aviso por sessão é enviado)';
$string['mergeuser'] = 'Combinar usuário';
$string['messagedselectedcountusersfailed'] = 'Falha ao enviar mensagem para {$a} dos usuários selecionados.';
$string['messagedselecteduserfailed'] = 'Falha ao enviar uma mensagem para {$a->fullname}.';
$string['mobilesessionfrom'] = 'Mostrar sessões anteriores à última';
$string['mobilesessionfrom_help'] = 'Permite que a lista de sessões seja restringida ao marcar no aplicativo - mostra apenas sessões que começaram desde esse valor';
$string['mobilesessionto'] = 'Mostrar sessões futuras';
$string['mobilesessionto_help'] = 'Permite que a lista de sessões seja restringida para mostrar apenas um pequeno número de sessões futuras.';
$string['mobilesettings'] = 'Configurações do aplicativo móvel';
$string['mobilesettings_help'] = 'Essas configurações controlam o comportamento do aplicativo móvel Moodle';
$string['modulename'] = 'Presença';
$string['modulename_help'] = 'O módulo de atividade de frequência permite ao professor registrar a presença durante a aula e aos estudantes visualizarem os seus dados de frequência.

O professor pode criar várias sessões e registrar a frequência como "Presente", "Ausente", "Atrasado" ou "Dispensado", ou modificar as opções de acordo com as suas necessidades.

Relatórios estão disponíveis para toda a turma ou individualmente para cada estudante.';
$string['modulename_summary'] = 'Registra e gerencia a presença dos estudantes nas sessões, dando a cada estudante acesso aos seus próprios relatórios de presença.';
$string['modulenameplural'] = 'Presenças';
$string['months'] = 'Meses';
$string['moreattendance'] = 'A presença foi registrada com sucesso para esta página';
$string['moveleft'] = 'Mover para a esquerda';
$string['moveright'] = 'Mover para a direita';
$string['multisessionexpanded'] = 'Sessões múltiplas expandidas';
$string['multisessionexpanded_desc'] = 'Mostrar as configurações de "Múltiplas sessões" como expandidas por padrão ao criar novas sessões.';
$string['mustselectusers'] = 'Deve selecionar usuários para exportar';
$string['name'] = 'Nome';
$string['newdate'] = 'Nova data';
$string['newduration'] = 'Nova duração';
$string['newstatusset'] = 'Novo conjunto de status';
$string['noabsentstatusset'] = 'O status definido como em uso não possui um status a ser usado quando não estiver marcado.';
$string['noattendanceusers'] = 'Não é possível exportar dados, pois não há estudantes inscritos no curso.';
$string['noattforuser'] = 'Não existem registros de presença para o usuário';
$string['noautomark'] = 'Desabilitado';
$string['nocapabilitytotakethisattendance'] = 'Você tentou alterar a presença de uma sessão com o cmid: {$a} para uma que você não tem permissão de modificar.';
$string['nodescription'] = 'Sessão de aula regular';
$string['noeventstoreset'] = 'Não há eventos de calendário que exijam uma atualização.';
$string['nogroups'] = 'Esta atividade foi definida para usar grupos, mas não existem grupos no curso.';
$string['noguest'] = 'Visitantes não podem ver presença';
$string['noofdaysabsent'] = 'Nº de dias ausente';
$string['noofdaysexcused'] = 'Nº de dias dispensado';
$string['noofdayslate'] = 'Nª de dias atrasado';
$string['noofdayspresent'] = 'Nº de dias presente';
$string['nosessiondayselected'] = 'Nenhum dia de sessão selecionado';
$string['nosessionexists'] = 'Nenhuma sessão existe para este curso';
$string['nosessionsselected'] = 'Nenhuma sessão selecionada';
$string['notfound'] = 'Atividade de presença não encontrada para o curso!';
$string['notifytask'] = 'Enviar avisos aos usuários';
$string['notmember'] = 'não membro';
$string['notset'] = 'não definido';
$string['nounmarkedstatusset'] = 'Não há nenhum status não marcado configurado para esta sessão (id:{$a->sessionid}). Para corrigir isso, atualize o <a href="{$a->url}">Conjunto de status</a>';
$string['noupgradefromthisversion'] = 'O módulo attendance não pode ser atualizado a partir da versão do attforblock instalado. Por favor, remova o attforblock ou atualize-o para a última versão antes de instalar o novo módulo attendance.';
$string['nousers'] = 'Não foram encontrados usuários inscritos para registrar a presença.';
$string['numsessions'] = 'Número de sessões';
$string['numsessionstaken'] = 'Número de sessões realizadas';
$string['olddate'] = 'Data anterior';
$string['onactivitycompletion'] = 'Na conclusão da atividade';
$string['onlyselectedusers'] = 'Exporte usuários específicos';
$string['overallsessions'] = 'Durante toda as sessões';
$string['overallsessions_help'] = 'Mostra estatísticas para todas as sessões, incluindo as que ainda não foram registradas (passado e futuro):
<ul>
    <li><strong>Sessões</strong>: número total de sessões.</li>
    <li><strong>Pontos</strong>: pontos atribuídos com base nas sessões registradas.</li>
    <li><strong>Porcentagem</strong>: porcentagem de pontos atribuídos sobre os pontos máximos possíveis para todas as sessões.</li>
</ul>';
$string['oversessionstaken'] = 'Sessões anteriores';
$string['oversessionstaken_help'] = 'Mostra estatísticas para as sessões onde a presença foi registrada:
<ul>
    <li><strong>Sessões</strong>: número de sessões com registro.</li>
    <li><strong>Pontos</strong>: pontos atribuídos com base nas sessões realizadas.</li>
    <li><strong>Porcentagem</strong>: porcentagem de pontos atribuídos no máximo dos pontos possíveis das sessões realizadas.</li>
</ul>';
$string['pageof'] = 'Página {$a->page} de {$a->numpages}';
$string['participant'] = 'Participant';
$string['password'] = 'Senha';
$string['passwordgrp'] = 'Senha do estudante';
$string['passwordgrp_help'] = 'Se configurado, os estudantes serão obrigados a inserir esta senha antes para definir seu próprio status de presença para a sessão. Se vazio, nenhuma senha é necessária.';
$string['passwordheader'] = 'Use a senha listada abaixo para registrar sua presença';
$string['passwordrequired'] = 'Você deve inserir a senha da sessão antes de enviar sua participação';
$string['percentage'] = 'Porcentagem';
$string['percentageallsessions'] = 'Porcentagem em todas as sessões';
$string['percentagesessionscompleted'] = 'Porcentagem durante as sessões realizadas';
$string['pluginadministration'] = 'Administração da presença';
$string['pluginname'] = 'Presença';
$string['points'] = 'Pontos';
$string['pointsallsessions'] = 'Pontos em todas as sessões';
$string['pointssessionscompleted'] = 'Pontos durante as sessões realizadas';
$string['preferences_desc'] = 'Alterações na definição do status afetarão as sessões de presença existentes e podem afetar as avaliações.';
$string['preventsharederror'] = 'A presença automática foi desativada para esta sessão porque este dispositivo parece ter sido usado para registrar a presença de outro estudante.';
$string['preventsharedip'] = 'Impedir que os estudantes compartilhem o endereço IP';
$string['preventsharedip_help'] = 'Impedir que os estudantes usem o mesmo dispositivo (identificado com o endereço IP) para registrar a frequência para outros estudantes.';
$string['preventsharediptime'] = 'Tempo para permitir reuso do endereço IP (minutos)';
$string['preventsharediptime_help'] = 'Permitir que um endereço IP seja reutilizado para marcar presença nesta sessão após esse tempo ter decorrido.';
$string['preview'] = 'Visualização de arquivo';
$string['previewhtml'] = 'Visualização em formato HTML';
$string['priorto'] = 'A data da sessão é anterior à data de início do curso ({$a}), portanto as novas sessões agendadas antes dessa data ficarão ocultas (não acessíveis). Você pode alterar a data de início do curso a qualquer momento (consulte as configurações do curso) para ter acesso as sessões anteriores. <br/> <br/> Por favor, altere a data da sessão ou simplesmente clique no botão "Adicionar sessão" novamente para confirmar?';
$string['privacy:metadata:attendancelog'] = 'Registro das presenças de usuários registradas.';
$string['privacy:metadata:attendancesessions'] = 'Sessões em que a presença será registrada.';
$string['privacy:metadata:attendancewarningdone'] = 'Registro dos avisos enviados aos usuários sobre seu histórico de presença.';
$string['privacy:metadata:duration'] = 'Duração da sessão em segundos';
$string['privacy:metadata:groupid'] = 'ID do grupo associado à sessão.';
$string['privacy:metadata:ipaddress'] = 'Endereço IP de onde a presença foi registrada.';
$string['privacy:metadata:lasttaken'] = 'Registro de data e hora da última vez em que a presença na sessão foi verificada.';
$string['privacy:metadata:lasttakenby'] = 'ID do usuário que registrou a última presença nesta sessão.';
$string['privacy:metadata:notifyid'] = 'ID do aviso de sessão de presença associado.';
$string['privacy:metadata:preference:attendance_gridcolumns'] = 'Número de colunas a exibir ao registrar presença na visão em grade.';
$string['privacy:metadata:preference:attendance_take_view_mode'] = 'Modo de visualização preferido para registrar presença (lista ou grade).';
$string['privacy:metadata:preference:mod_attendance_statusdropdown'] = 'Escopo preferido para aplicar um status a todos os estudantes (todos ou apenas os não selecionados).';
$string['privacy:metadata:remarks'] = 'Comentários sobre a presença do usuário.';
$string['privacy:metadata:sessdate'] = 'Registro de data e hora do início da sessão.';
$string['privacy:metadata:sessionid'] = 'ID da sessão de presença.';
$string['privacy:metadata:statusid'] = 'ID do status da frequência do estudante.';
$string['privacy:metadata:statusset'] = 'O status é definido de acordo com o ID de status correspondente.';
$string['privacy:metadata:studentid'] = 'ID do estudante com presença registrada.';
$string['privacy:metadata:takenby'] = 'ID do usuário que registrou a presença do estudante.';
$string['privacy:metadata:timemodified'] = 'Registro de data e hora da última modificação da sessão';
$string['privacy:metadata:timesent'] = 'Registro de data e hora em que o aviso foi enviado.';
$string['privacy:metadata:timetaken'] = 'Registro de data e hora em que a presença do estudante foi registrada.';
$string['privacy:metadata:userid'] = 'ID do usuário para enviar o aviso.';
$string['processingfile'] = 'Processando arquivo';
$string['qr_cookie_error'] = 'O QR code da sessão expirou.';
$string['qr_pass_wrong'] = 'O QR code expirou. Por favor, escaneie o QR code novamente.';
$string['qrcode'] = 'QR code';
$string['qrcodeandpasswordheader'] = 'Digitalize o QR code abaixo ou use a senha listada abaixo para marcar sua presença';
$string['qrcodeheader'] = 'Digitalize o QR code abaixo para marcar sua presença';
$string['qrcodevalidafter'] = 'segundos';
$string['qrcodevalidbefore'] = 'QR code válido para:';
$string['randomizepasscodesonrestore'] = 'Códigos aleatórios na restauração';
$string['randomizepasscodesonrestore_desc'] = 'Ao restaurar/copiar um curso, substitua os códigos de acesso de sessão existentes por novos códigos aleatórios.';
$string['randompassword'] = 'Senha aleatória';
$string['remark'] = 'Observação para: {$a}';
$string['remarks'] = 'Observações';
$string['repeatasfollows'] = 'Repita a sessão acima, da seguinte forma';
$string['repeatevery'] = 'Repetir a cada';
$string['repeaton'] = 'Repetir';
$string['repeatuntil'] = 'Repetir até';
$string['report'] = 'Relatório';
$string['reportsessiondate'] = 'Data da sessão';
$string['reportsessionduration'] = 'Duração da sessão';
$string['reportsessionlasttaken'] = 'Tempo da última sessão (professor)';
$string['required'] = 'Obrigatório*';
$string['requiredentries'] = 'Registros temporários sobrescreveram registro de presença';
$string['requiredentry'] = 'Guia de ajuda de usuários temporários';
$string['requiredentry_help'] = '<p align="center"><b>Frequência</b></p>
<p align="left"><strong>Unificar contas</strong></p>
<p align="left">
<table border="2" cellpadding="4">
    <tr>
        <th>Usuário Moodle</th>
        <th>Usuário temporário</th>
        <th>Ação</th>
    </tr>
    <tr>
        <td>Informação de presença</td>
        <td>Informação de presença</td>
        <td>Usuário temporário irá sobrepor usuário do Moodle</td>
    </tr>
    <tr>
        <td>Sem informação de presença</td>
        <td>Informação de presença</td>
        <td>Presença de usuário temporário será transferida para usuário do Moodle</td>
    </tr>
    <tr>
        <td>Informação de presença</td>
        <td>Sem informação de presença</td>
        <td>Usuário temporário será excluído</td>
    </tr>
    <tr>
        <td>Sem informação de presença</td>
        <td>Sem informação de presença</td>
        <td>Usuário temporário será excluído</td>
    </tr>
</table>

</p>
<p align="left"><strong>Usuário temporário será excluído em todos casos de unificação de usuário</strong></p>';
$string['requiresubnet'] = 'Exigir endereço de rede';
$string['requiresubnet_help'] = 'O registro de presença pode ser restrito a sub-redes específicas, se definida uma lista separada por vírgulas de endereços IP parciais ou completos.';
$string['resetcaledarcreate'] = 'Os eventos do calendário foram habilitados, mas várias sessões existentes não têm eventos. Deseja criar eventos do calendário para todas as sessões existentes?';
$string['resetcaledardelete'] = 'Os eventos do calendário foram desativados, mas várias sessões existentes têm eventos que devem ser excluídos. Deseja excluir todos os eventos existentes?';
$string['resetcalendar'] = 'Redefinir calendário';
$string['resetdescription'] = 'Lembre-se que excluir os dados de presença irá apagar a informação do banco de dados. Você pode apenas ocultar antigas sessões que tiveram a data de início do curso alteradas.';
$string['resetstatuses'] = 'Redefinir status padrão';
$string['restoredefaults'] = 'Restaurar padrões';
$string['resultsperpage'] = 'Resultados por página';
$string['resultsperpage_desc'] = 'Número de estudantes mostrados por página';
$string['rotateqrcode'] = 'Alternar QR code';
$string['rotateqrcode_cleartemppass_task'] = 'Tarefa para limpar senhas temporárias geradas pela funcionalidade de alternar o QR code.';
$string['rotateqrcodeexpirymargin'] = 'Alternar a margem de expiração do QR code/senha (segundos)';
$string['rotateqrcodeexpirymargin_desc'] = 'Intervalo de tempo (segundos) para permitir QR code/senha expirados.';
$string['rotateqrcodeinterval'] = 'Alternar QR code/intervalo de senha (segundos)';
$string['rotateqrcodeinterval_desc'] = 'Intervalo de tempo (segundos) para alternar entre QR code/senha.';
$string['save'] = 'Salvar presença';
$string['saveandshownext'] = 'Salvar e mostrar próxima página';
$string['scantime'] = 'Tempo da digitalização';
$string['scantime_help'] = 'Isso permite que um timestamp seja incluído no arquivo de importação - ele tentará converter o timestamp passado usando a função strtotime do PHP e então usar as configurações de status de frequência para decidir qual status definir para o usuário';
$string['search:activity'] = 'Presença - informação da atividade';
$string['selectactivity'] = 'Selecionar atividade';
$string['session'] = 'Sessão';
$string['session_help'] = 'Sessão';
$string['sessionadded'] = 'Sessão adicionada com sucesso';
$string['sessionalreadyexists'] = 'Sessão já existe para esta data';
$string['sessiondate'] = 'Data da sessão';
$string['sessiondays'] = 'Dias da sessão';
$string['sessiondeleted'] = 'Sessão excluída com sucesso';
$string['sessiondescription'] = 'Descrição da sessão';
$string['sessionduplicate'] = 'Existe uma sessão duplicada para o curso: {$a->course} na frequência: {$a->activity}, {$a->date}';
$string['sessionexist'] = 'Sessão não adicionada (já existe)!';
$string['sessiongenerated'] = 'Uma sessão foi gerada com sucesso';
$string['sessions'] = 'Sessões';
$string['sessionsallcourses'] = 'Todos os cursos';
$string['sessionsbyactivity'] = 'Instância da frequência';
$string['sessionsbycourse'] = 'Curso';
$string['sessionsbydate'] = 'Semana';
$string['sessionscompleted'] = 'Sessões registradas';
$string['sessionscurrentcourses'] = 'Cursos atuais';
$string['sessionsgenerated'] = '{$a} sessões geradas com sucesso';
$string['sessionsids'] = 'IDs das sessões';
$string['sessionsnotfound'] = 'Não existem sessões no intervalo de tempo selecionado';
$string['sessionstartdate'] = 'Data de início da sessão';
$string['sessionstotal'] = 'Número total de sessões';
$string['sessionsupdated'] = 'Sessões atualizadas';
$string['sessiontype'] = 'Tipo de sessão';
$string['sessiontype_help'] = 'Você pode adicionar sessões para todos os estudantes ou para grupos de estudantes. A capacidade para definir tipos diferentes depende da modalidade de grupo da atividade:

 * Na modalidade "Nenhum grupo" você pode adicionar somente sessões para todos os estudantes.
 * Na modalidade  "Grupos separados" você pode adicionar somente sessões em grupo.
 * Na modalidade "Grupos visíveis" é possível adicionar sessões para todo os estudantes e sessões em grupo.';
$string['sessiontypeshort'] = 'Tipo';
$string['sessionunknowngroup'] = 'Uma sessão especifica grupo(s) desconhecido(s): {$a}';
$string['sessionupdated'] = 'Sessão atualizada com sucesso';
$string['set_by_student'] = 'Autoregistrado';
$string['setallstatuses'] = 'Definir o status para';
$string['setallstatusesto'] = 'Definir status para «{$a}»';
$string['setperiod'] = 'Tempo em minutos definido para liberar IP';
$string['settings'] = 'Configurações';
$string['setunmarked'] = 'Definir automaticamente quando não está marcado';
$string['setunmarked_help'] = 'Se habilitado na sessão, define este status para o estudante que não marcou sua própria presença.';
$string['showdefaults'] = 'Mostrar padrões';
$string['showduration'] = 'Mostrar duração';
$string['showextrauserdetails'] = 'Mostrar detalhes extras do usuário';
$string['showqrcode'] = 'Mostrar QR code';
$string['showsessiondescriptiononreport'] = 'Mostrar a descrição da sessão no relatório';
$string['showsessiondescriptiononreport_desc'] = 'Mostrar descrição da sessão na lista do relatório de frequência.';
$string['showsessiondetails'] = 'Mostrar detalhes da sessão';
$string['somedisabledstatus'] = '(Algumas opções foram removidas, pois a sessão foi iniciada.)';
$string['sortedgrid'] = 'Grade ordenada';
$string['sortedlist'] = 'Lista ordenada';
$string['startofperiod'] = 'Início do período';
$string['starttime'] = 'Início';
$string['status'] = 'Status';
$string['statusall'] = 'todos';
$string['statusdeleted'] = 'Status excluído';
$string['statuses'] = 'Status';
$string['statusset'] = 'Defina status  {$a}';
$string['statussetsettings'] = 'Definir status';
$string['statustotalcount'] = 'Status {$a} - Contagem total';
$string['statustotalcountcurrentweek'] = 'Status {$a} - Contagem total para a semana atual';
$string['statustotalcountpreviousweek'] = 'Status {$a} - Contagem total para a semana anterior';
$string['statusunselected'] = 'não selecionado';
$string['strftimedm'] = '%d/%m';
$string['strftimedmw'] = '<nobr>%a %b %d</nobr>';
$string['strftimedmy'] = '%d/%m/%Y';
$string['strftimedmyhm'] = '%d/%m/%Y %H:%M';
$string['strftimedmyw'] = '%d/%m/%y (%a)';
$string['strftimeh'] = '%H';
$string['strftimehm'] = '%H:%M';
$string['strftimeshortdate'] = '%d/%m/%Y';
$string['studentid'] = 'ID do Estudante';
$string['studentmarked'] = 'Sua presença nesta sessão foi gravada.';
$string['studentmarking'] = 'Registro do estudante';
$string['studentpassword'] = 'Senha do estudante';
$string['studentrecordingexpanded'] = 'Registro de estudante expandido';
$string['studentrecordingexpanded_desc'] = 'Mostrar as configurações de "Registro do estudante" como expandidas por padrão ao criar novas sessões.';
$string['studentscanmark'] = 'Permitir que os próprios estudantes registrem suas presenças';
$string['studentscanmark_desc'] = 'Se marcados, os professores poderão permitir que os estudante marquem sua própria presença.';
$string['studentscanmark_help'] = 'Se marcado, os próprios estudantes poderão alterar o status para a sessão.';
$string['studentscanmarksessiontime'] = 'Estudantes registram presença durante o tempo de sessão';
$string['studentscanmarksessiontime_desc'] = 'Se marcado, os estudantes podem registrar sua presença somente durante a sessão.';
$string['studentscanmarksessiontimeend'] = 'Final de sessão (minutos)';
$string['studentscanmarksessiontimeend_desc'] = 'Se a sessão não tem um final, quantos minutos a sessão estará disponível para que os estudante possam registrar sua presença.';
$string['studentsearlyopentime'] = 'Sessão aberta com antecedência para marcação';
$string['studentsearlyopentime_help'] = 'Isso permite que os professores iniciem a sessão mais cedo, possibilitando o registro da presença antes do horário de início oficial.';
$string['submit'] = 'Enviar';
$string['submitattendance'] = 'Registrar presença';
$string['submitattendancefuture'] = 'Comunicar ausência futura';
$string['submitpassword'] = 'Enviar a senha';
$string['subnet'] = 'Sub-rede';
$string['subnetactivitylevel'] = 'Permitir configuração de sub-rede no nível de atividade';
$string['subnetactivitylevel_desc'] = 'Se habilitado, os professores podem substituir a sub-rede padrão no nível de atividade ao criar uma presença. Caso contrário, o padrão do site será utilizado ao criar uma sessão.';
$string['subnetwrong'] = 'A presença só pode ser registrada em determinados locais, e esse computador não está na lista permitida.';
$string['summary'] = 'Resumo';
$string['tablerenamefailed'] = 'A renomeação da antiga tabela do attforblock para o attendance falhou';
$string['tactions'] = 'Ação';
$string['takeattendance'] = 'Registrar presença';
$string['takensessions'] = 'Sessões realizadas';
$string['tcreated'] = 'Criado';
$string['tempaddform'] = 'Adicionar usuário temporário';
$string['tempexists'] = 'Já existe um usuário temporário com este endereço de email';
$string['temptable'] = 'Lista de usuário temporário';
$string['tempuser'] = 'Usuário temporário';
$string['tempusermerge'] = 'Combinar usuário temporário';
$string['tempusers'] = 'Usuários temporários';
$string['tempusersedit'] = 'Editar usuário temporário';
$string['tempuserslist'] = 'Usuários temporários';
$string['thirdpartyemails'] = 'Notificar outros usuários';
$string['thirdpartyemails_help'] = 'Lista de outros usuários que serão notificados. (requer capacidade mod / attendance: viewreports)';
$string['thirdpartyemailsubject'] = 'Aviso de presença';
$string['thirdpartyemailtext'] = 'A presença de {$a->firstname} {$a->lastname} dentro de {$a->coursename} {$a->aname} é menor que {$a->warningpercent} ({$a->percent})';
$string['thirdpartyemailtextfooter'] = 'Você está recebendo isso porque o professor deste curso adicionou seu e-mail à lista de destinatário';
$string['thiscourse'] = 'Este curso';
$string['time'] = 'Tempo';
$string['timeahead'] = 'Não podem ser criadas sessões que excedem um ano. Por favor, ajuste as datas de início e término.';
$string['timemodified'] = 'Tempo modificado';
$string['timetaken'] = 'Tempo de presença registrada';
$string['to'] = 'até:';
$string['todate'] = 'para data';
$string['totalnumsessions'] = 'Número total de sessões';
$string['triggered'] = 'Primeiro notificado';
$string['tuseremail'] = 'E-mail';
$string['tusername'] = 'Nome completo';
$string['ungraded'] = 'Sessões não avaliadas';
$string['unknowngroup'] = 'Grupo desconhecido';
$string['unknownstatus'] = 'ID de status desconhecido: {$a}';
$string['update'] = 'Atualizar';
$string['updateattendance'] = 'Atualizar presença';
$string['uploadattendance'] = 'Enviar frequência por CSV';
$string['usedefaultsubnet'] = 'Utilizar o padrão';
$string['usemessageform'] = 'ou use o formulário abaixo para enviar uma mensagem para os estudantes selecionados';
$string['userexistingstatus'] = 'Sua presença já foi marcada como: <strong>{$a}</strong>, use o formulário abaixo para alterá-la, se necessário.';
$string['userexists'] = 'Já existem um usuário real com este endereço de email';
$string['userid'] = 'ID do usuário';
$string['userimportfield'] = 'Campo externo do usuário';
$string['userimportfield_help'] = 'Campo do arquivo CSV enviado que contem a identificação do usuário';
$string['userimportto'] = 'Campo do usuário no Moodle';
$string['userimportto_help'] = 'Campo do Moodle que corresponde aos dados da exportação do CSV';
$string['users'] = 'Usuário para exportar';
$string['usersessiongrade'] = 'Nota da sessão do usuário';
$string['usersessionremarks'] = 'Observações da sessão do usuário';
$string['usersessiontaken'] = 'Sessão do usuário registrada';
$string['userstatus'] = 'Status da sessão do usuário';
$string['usestatusset'] = 'Use a definição de status';
$string['variable'] = 'variável';
$string['variablesupdated'] = 'Variáveis atualizadas com sucesso';
$string['versionforprinting'] = 'versão para impressão';
$string['viewmode'] = 'Modo de visualização';
$string['warnafter'] = 'Número de sessões realizadas antes do aviso';
$string['warnafter_help'] = 'Os avisos só serão disparados quando o usuário tiver sua presença registrada por pelo menos este número de sessões.';
$string['warningdeleted'] = 'Aviso excluído';
$string['warningdesc'] = 'Esses avisos serão automaticamente adicionados as novas atividades de presença. Se mais de um aviso for disparado exatamente ao mesmo tempo, somente o aviso com o limite mais baixo será enviado.';
$string['warningdesc_course'] = 'As entradas de avisos aqui estabelecidas afetam o relatório de ausência e permitem que os estudantes e terceiros sejam notificados. Se mais de um aviso for disparado exatamente ao mesmo tempo, somente o aviso com o limite de aviso mais baixo será enviado.';
$string['warningfailed'] = 'Você não pode criar um aviso que use a mesma porcentagem e número de sessões.';
$string['warningpercent'] = 'Avise se a percentagem está abaixo';
$string['warningpercent_help'] = 'Um aviso será ativado quando a porcentagem geral estiver abaixo desse número.';
$string['warnings'] = 'Definir avisos';
$string['warningthreshold'] = 'Entrada de aviso';
$string['warningupdated'] = 'Avisos atualizados';
$string['week'] = 'semana(s)';
$string['weekcommencing'] = 'Semana começando em';
$string['weeks'] = 'Semanas';
$string['youcantdo'] = 'Você não pode fazer nada';
