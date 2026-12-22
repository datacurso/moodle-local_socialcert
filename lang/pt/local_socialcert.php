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
 * Plugin version and other meta-data are defined here.
 *
 * @package     local_socialcert
 * @copyright   2025 Manuel Bojaca <manuel@buendata.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['ai_actioncall'] = 'Crie uma mensagem profissional para a sua publicação no LinkedIn com um único clique';
$string['ai_field_heading'] = 'Texto da publicação';
$string['aiassistant_enabled'] = 'Ativar assistente de IA';
$string['aiassistant_enabled_desc'] = 'Mostra o cartão de IA que redige a publicação do LinkedIn. Quando desativado, apenas a opção Compartilhar no LinkedIn é exibida. Cada geração consome créditos de IA da licença. Os serviços de IA da Datacurso limitam por padrão cada utilizador a 5 solicitações de IA por hora para este plugin. Um administrador só pode definir um limite mais rigoroso, na página de configurações do plugin do Provedor de IA Datacurso.';
$string['aiassistantdisabled'] = 'O assistente de IA está desativado neste site.';
$string['ailogoalt'] = 'Logotipo da Datacurso';
$string['airegionlabel'] = 'Assistente de IA para redigir a sua publicação';
$string['airesponsebtn'] = 'Ativar IA';
$string['avatarlabel'] = 'Foto de perfil de {$a}';
$string['buttonlabelshare'] = 'Compartilhar no LinkedIn';
$string['certerror'] = "Você precisa ter um certificado emitido antes de poder compartilhá-lo no LinkedIn.";
$string['certerrordownload'] = 'Obtenha primeiro o seu certificado: baixe-o nesta página para poder compartilhá-lo no LinkedIn.';
$string['certerrornoorg'] = 'O compartilhamento no LinkedIn ainda não está disponível: o administrador do site precisa configurar o ID da organização.';
$string['certificate_url'] = 'Link';
$string['certificateimage'] = 'certificate.png';
$string['checkproviderratelimit'] = 'Limite de uso do assistente de Compartilhar Certificado com IA';
$string['checkproviderratelimit_assistantoff'] = 'O assistente de IA está desativado, por isso nenhuma geração pode consumir créditos de IA.';
$string['checkproviderratelimit_creditonly'] = 'O assistente de IA está ativado e a este plugin aplica-se apenas o limite de créditos: solicitações simultâneas de um mesmo utilizador podem ultrapassá-lo. O Provedor de IA Datacurso instalado não tem o limite de solicitações aplicado pelo serviço: atualize-o para a versão 1.10.3 ou posterior.';
$string['checkproviderratelimit_details'] = 'Compartilhar Certificado com IA não conta solicitações por si próprio: os serviços de IA da Datacurso contam-nas, com um limite padrão de 5 solicitações por utilizador por hora que continua em vigor mesmo que seja desativado no Moodle. Um administrador só pode definir um limite mais rigoroso na página de configurações do provedor. Cada geração do assistente de IA consome créditos da licença do provedor. Esta verificação apenas informa: nunca bloqueia o assistente.';
$string['checkproviderratelimit_error'] = 'O assistente de IA está ativado e nenhum limite de uso se aplica a este plugin: os créditos de IA podem ser consumidos sem limite. O Provedor de IA Datacurso instalado não tem o limite de solicitações aplicado pelo serviço: atualize-o para a versão 1.10.3 ou posterior.';
$string['copyarticlebuttontext'] = 'Copiar artigo do LinkedIn';
$string['copyconfirmation'] = 'Copiado ✔';
$string['copyfailed'] = 'Não foi possível copiar o texto: o seu navegador bloqueou o acesso à área de transferência. Selecione o texto e copie-o manualmente.';
$string['copytextlabel'] = 'Copiar o texto gerado';
$string['description'] = 'Permite que o usuário compartilhe o seu certificado diretamente no LinkedIn.';
$string['errorcredits'] = 'Créditos de IA insuficientes. Visite <a href="https://shop.datacurso.com/index.php?m=tokens_manager" target="_blank">Gerenciar créditos</a> na loja Datacurso para alocar ou comprar mais créditos. Ou entre em contato com seu administrador.';
$string['errorgeneric'] = 'Ocorreu um erro ao gerar o conteúdo. Tente novamente mais tarde.';
$string['errorlicense'] = 'Sua licença não tem permissão para realizar esta solicitação. Gerencie suas licenças e créditos em <a href="https://shop.datacurso.com/index.php?m=tokens_manager" target="_blank">Gerenciar créditos</a> na loja Datacurso.';
$string['errorproviderdisabled'] = 'O assistente de IA não está disponível porque o provedor de IA da Datacurso está desativado neste site. Entre em contato com o administrador do site.';
$string['eventaitextgenerated'] = 'Texto de publicação gerado com IA';
$string['eventcertificateshared'] = 'Certificado compartilhado em uma rede social';
$string['generating'] = 'Gerando…';
$string['invalidcmid'] = 'O identificador da atividade da solicitação não é válido.';
$string['invalidsocialmedia'] = 'A rede social solicitada não é suportada pelo assistente.';
$string['linkcertbuttontext'] = 'Compartilhar no LinkedIn';
$string['linktext'] = 'Link do certificado';
$string['nocertificateissued'] = 'Você precisa de um certificado emitido nesta atividade antes de poder gerar o texto da publicação.';
$string['noissue'] = 'Você ainda não tem um certificado emitido para este curso.';
$string['notacertificateactivity'] = 'A atividade solicitada não é um certificado personalizado.';
$string['nothingtoshare'] = 'Ainda não há nada para compartilhar deste certificado.';
$string['organizationid'] = 'ID da organização no LinkedIn';
$string['organizationid_desc'] = 'ID numérico da empresa/organização usado pelo LinkedIn Add-to-Profile. Deixe em branco para desativar até que seja configurado.';
$string['organizationname'] = 'Nome da organização no LinkedIn';
$string['organizationname_desc'] = 'Nome da organização a ser exibido no LinkedIn. Deve corresponder exatamente ao nome utilizado no LinkedIn. Deixe em branco para desativar até que seja configurado.';
$string['pluginname'] = 'Compartilhar Certificado com IA';
$string['popupblocked'] = 'Ative as janelas pop-up para continuar.';
$string['privacy:metadata'] = 'O plugin Share Certificate AI não armazena nenhum dado pessoal na base de dados do site. Envia dados a serviços externos, declarados abaixo, entre eles o pseudónimo que o Datacurso AI Provider usa no lugar do identificador do utilizador.';
$string['privacy:metadata:aiservice'] = 'Dados do certificado e do curso enviados ao serviço de IA da Datacurso para redigir o texto da publicação. A Data Curso LLC trata estes dados por conta do site, segundo os seus termos de tratamento de dados, através do Datacurso AI Provider. O serviço não guarda o texto do pedido; a conservação no fornecedor externo do modelo de linguagem segue os seus próprios termos. O que se guarda fica associado ao pseudónimo do utilizador: os contadores dos limites até ao fim da sua janela, os pedidos sem assinatura válida durante 90 dias e o detalhe de consumo, que perde o pseudónimo aos 90 dias e é eliminado aos 400 dias. O Datacurso AI Provider elimina e exporta esses registos através da API de privacidade do Moodle. O livro de créditos da loja de licenças é conservado enquanto existir a licença; o seu acesso ou eliminação é pedido ao suporte da Datacurso em https://shop.datacurso.com. O pseudónimo do utilizador é o mesmo que o Datacurso AI Provider usa para todos os plugins de IA da Datacurso, pelo que os pedidos de acesso e eliminação identificam o utilizador através desse mesmo pseudónimo.';
$string['privacy:metadata:aiservice:certname'] = 'O nome do certificado sobre o qual a publicação é redigida.';
$string['privacy:metadata:aiservice:coursename'] = 'O nome do curso ao qual o certificado pertence.';
$string['privacy:metadata:aiservice:lang'] = 'O idioma do utilizador que pede a geração, para que o texto seja escrito nesse idioma.';
$string['privacy:metadata:aiservice:organizationname'] = 'O nome da organização emissora configurado pelo administrador do site.';
$string['privacy:metadata:aiservice:sitedata'] = 'O identificador do site e o URL do site utilizados para autorizar o pedido.';
$string['privacy:metadata:aiservice:socialmedia'] = 'A rede social para a qual a publicação é escrita, escolhida pelo utilizador.';
$string['privacy:metadata:aiservice:userid'] = 'Um pseudónimo do utilizador que pede a geração, próprio deste site e derivado do seu identificador. O Datacurso AI Provider coloca-o no lugar do identificador de utilizador do Moodle antes de o pedido sair do site, pelo que o identificador real nunca é enviado. É o mesmo pseudónimo que o Datacurso AI Provider usa para todos os plugins de IA da Datacurso.';
$string['privacy:metadata:linkedin'] = 'Dados da credencial enviados ao LinkedIn quando o utilizador partilha o certificado no seu perfil. Os dados só viajam quando o utilizador abre a ligação de partilha, e o LinkedIn passa a ser o responsável pelo que o utilizador adiciona ao seu perfil. O LinkedIn conserva-os enquanto o utilizador os mantiver no perfil, segundo a sua política de privacidade, e o utilizador pode removê-los a qualquer momento. Os pedidos de acesso ou eliminação dirigem-se ao LinkedIn segundo a sua política de privacidade em https://www.linkedin.com/legal/privacy-policy.';
$string['privacy:metadata:linkedin:certificationname'] = 'O nome da certificação adicionada ao perfil do LinkedIn.';
$string['privacy:metadata:linkedin:credentialcode'] = 'O código da credencial da emissão do certificado.';
$string['privacy:metadata:linkedin:expirationdate'] = 'O mês e o ano em que o certificado expira, quando tem data de expiração.';
$string['privacy:metadata:linkedin:issuedate'] = 'O mês e o ano de emissão do certificado.';
$string['privacy:metadata:linkedin:organizationid'] = 'O identificador numérico da organização no LinkedIn configurado pelo administrador do site.';
$string['privacy:metadata:linkedin:verificationlink'] = 'O link público de verificação do certificado.';
$string['providerlimit_active'] = 'O Provedor de IA Datacurso limita este plugin a {$a->limit} créditos por utilizador a cada {$a->window}.';
$string['providerlimit_assistantoff'] = 'O assistente de IA está desativado, por isso nenhuma geração pode consumir créditos de IA. Quando estiver ativado, os serviços de IA da Datacurso limitam por padrão cada utilizador a 5 solicitações por hora.';
$string['providerlimit_configure'] = 'Configurar o limite de uso do provedor';
$string['providerlimit_creditonly'] = 'O limite de créditos só conta os créditos depois que a IA responde, então várias solicitações enviadas ao mesmo tempo por um mesmo utilizador podem ser todas aceitas e ultrapassá-lo. O Provedor de IA Datacurso instalado não tem o limite de solicitações, que o serviço conta antes de gerar: atualize-o para a versão 1.10.3 ou posterior.';
$string['providerlimit_creditonly_title'] = 'Solicitações simultâneas podem ultrapassar o limite de créditos';
$string['providerlimit_missing'] = 'O Provedor de IA Datacurso instalado não tem o limite de solicitações aplicado pelo serviço. Cada geração consome créditos de IA da licença e um utilizador com um certificado emitido pode chamar o serviço web de geração de forma direta e repetida. Atualize o provedor para a versão 1.10.3 ou posterior.';
$string['providerlimit_missing_title'] = 'Os créditos de IA não estão protegidos';
$string['providerlimit_notice'] = 'Limite de uso do assistente de IA';
$string['providerlimit_requests_active'] = 'Os serviços de IA da Datacurso limitam este plugin a {$a->limit} solicitações por utilizador a cada {$a->window}. Cada solicitação é contada antes de gerar qualquer texto.';
$string['sharecompleted'] = 'Compartilhamento no LinkedIn concluído.';
$string['shareinstruction'] = 'Celebre a sua conquista! Clique abaixo para exibir o seu certificado no LinkedIn e contar à sua rede sobre o seu sucesso:';
$string['sharenowavailable'] = 'O seu certificado já foi emitido, portanto agora você pode compartilhá-lo no LinkedIn.';
$string['sharesubtitle'] = 'Publicaremos um link verificável do seu certificado.';
$string['sharetitle'] = 'Compartilhe a sua conquista no LinkedIn';
$string['socialcert:useaiassistant'] = 'Usar o assistente de IA para redigir o texto da publicação';
$string['socialcert:viewsharepanel'] = 'Ver o painel para compartilhar o certificado em redes sociais';
$string['verifywarning'] = 'A verificação de certificados está desativada, portanto o link publicado no LinkedIn não poderá ser verificado por terceiros.';
$string['whatsharelabel'] = 'O que compartilhamos?';
