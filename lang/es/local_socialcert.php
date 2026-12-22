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

$string['ai_actioncall']   = 'Crea un mensaje profesional para tu publicación de LinkedIn con un solo clic';
$string['ai_field_heading'] = 'Texto del Post';
$string['aiassistant_enabled'] = 'Habilitar asistente de IA';
$string['aiassistant_enabled_desc'] = 'Muestra la tarjeta de IA que redacta la publicación de LinkedIn. Si se desactiva, solo se muestra la opción Compartir en LinkedIn. Cada generación consume créditos de IA de la licencia. Los servicios de IA de Datacurso limitan por defecto a cada usuario a 5 solicitudes de IA por hora para este complemento. Un administrador solo puede definir un límite más estricto, en la página de ajustes del complemento del Proveedor de IA Datacurso.';
$string['aiassistantdisabled'] = 'El asistente de IA está desactivado en este sitio.';
$string['ailogoalt'] = 'Logotipo de Datacurso';
$string['airegionlabel'] = 'Asistente de IA para redactar tu publicación';
$string['airesponsebtn'] = 'Activar IA';
$string['avatarlabel'] = 'Foto de perfil de {$a}';
$string['buttonlabelshare']  = 'Compartir en LinkedIn';
$string['certerror'] = "Necesitas tener un certificado emitido antes de poder compartirlo en LinkedIn.";
$string['certerrordownload'] = 'Obtén primero tu certificado: descárgalo desde esta página para poder compartirlo en LinkedIn.';
$string['certerrornoorg'] = 'Compartir en LinkedIn aún no está disponible: el administrador del sitio debe configurar el ID de organización.';
$string['certificate_url']   = 'Enlace';
$string['certificateimage'] = 'certificado.png';
$string['checkproviderratelimit'] = 'Límite de uso del asistente de Compartir Certificado IA';
$string['checkproviderratelimit_assistantoff'] = 'El asistente de IA está desactivado, así que ninguna generación puede consumir créditos de IA.';
$string['checkproviderratelimit_creditonly'] = 'El asistente de IA está activado y a este complemento solo se le aplica el límite de créditos: las solicitudes simultáneas de un mismo usuario pueden superarlo. El Proveedor de IA Datacurso instalado no tiene el límite de solicitudes que aplica el servicio: actualícelo a la versión 1.10.3 o posterior.';
$string['checkproviderratelimit_details'] = 'Compartir Certificado IA no cuenta solicitudes por sí mismo: las cuentan los servicios de IA de Datacurso, con un límite por defecto de 5 solicitudes por usuario cada hora que sigue vigente aunque se desactive en Moodle. Un administrador solo puede definir un límite más estricto en la página de ajustes del proveedor. Cada generación del asistente de IA consume créditos de la licencia del proveedor. Este chequeo solo informa: nunca bloquea el asistente.';
$string['checkproviderratelimit_error'] = 'El asistente de IA está activado y a este complemento no se le aplica ningún límite de uso: los créditos de IA pueden gastarse sin límite. El Proveedor de IA Datacurso instalado no tiene el límite de solicitudes que aplica el servicio: actualícelo a la versión 1.10.3 o posterior.';
$string['copyarticlebuttontext'] = 'Copiar artículo de LinkedIn';
$string['copyconfirmation'] = 'Copiado ✔';
$string['copyfailed'] = 'No se pudo copiar el texto: tu navegador bloqueó el acceso al portapapeles. Selecciona el texto y cópialo manualmente.';
$string['copytextlabel'] = 'Copiar el texto generado';
$string['description'] = 'Permite al usuario compartir su certificado directamente en LinkedIn.';
$string['errorcredits'] = 'Créditos de IA insuficientes. Visita <a href="https://shop.datacurso.com/index.php?m=tokens_manager" target="_blank">Administrar créditos</a> en la tienda de Datacurso para asignar o comprar más créditos. O contacta a tu administrador.';
$string['errorgeneric'] = 'Se produjo un error al generar el contenido. Por favor, inténtalo de nuevo más tarde.';
$string['errorlicense'] = 'Tu licencia no está autorizada para realizar esta solicitud. Administra tus licencias y créditos en <a href="https://shop.datacurso.com/index.php?m=tokens_manager" target="_blank">Administrar créditos</a> en la tienda de Datacurso.';
$string['errorproviderdisabled'] = 'El asistente de IA no está disponible porque el proveedor de IA de Datacurso está deshabilitado en este sitio. Por favor, contacta al administrador del sitio.';
$string['eventaitextgenerated'] = 'Texto de publicación generado con IA';
$string['eventcertificateshared'] = 'Certificado compartido en una red social';
$string['generating'] = 'Generando…';
$string['invalidcmid'] = 'El identificador de la actividad de la solicitud no es válido.';
$string['invalidsocialmedia'] = 'La red social solicitada no es compatible con el asistente.';
$string['linkcertbuttontext'] = 'Compartir en LinkedIn';
$string['linktext'] = 'Enlace del certificado';
$string['nocertificateissued'] = 'Necesitas un certificado emitido en esta actividad antes de poder generar el texto de la publicación.';
$string['noissue'] = 'Aún no tienes un certificado emitido para este curso.';
$string['notacertificateactivity'] = 'La actividad solicitada no es un Certificado personalizado.';
$string['nothingtoshare'] = 'Todavía no hay nada que compartir de este certificado.';
$string['organizationid'] = 'ID de organización en LinkedIn';
$string['organizationid_desc'] = 'ID numérico de la empresa/organización usado por LinkedIn Add-to-profile. Déjalo vacío para deshabilitar hasta configurarlo.';
$string['organizationname'] = 'Nombre de la organización en LinkedIn';
$string['organizationname_desc'] = 'Nombre de la organización que se mostrará en LinkedIn. Debe coincidir exactamente con cómo aparece en LinkedIn. Déjelo vacío para deshabilitar hasta que se configure.';
$string['pluginname'] = 'Compartir Certificado IA';
$string['popupblocked']      = 'Activa las ventanas emergentes para continuar.';
$string['privacy:metadata'] = 'El complemento Share Certificate AI no almacena ningún dato personal en la base de datos del sitio. Envía datos a servicios externos, declarados a continuación, entre ellos el seudónimo que el Datacurso AI Provider usa en lugar del identificador del usuario.';
$string['privacy:metadata:aiservice'] = 'Datos del certificado y del curso enviados al servicio de IA de Datacurso para redactar el texto de la publicación. Data Curso LLC trata estos datos por cuenta del sitio, según sus condiciones de tratamiento de datos, a través del Datacurso AI Provider. El servicio no guarda el texto de la solicitud; la conservación en el proveedor externo del modelo de lenguaje sigue sus propias condiciones. Lo que se guarda queda asociado al seudónimo del usuario: los contadores de los límites hasta que termina su ventana, las solicitudes sin firma válida durante 90 días y el detalle de consumo, que pierde el seudónimo a los 90 días y se elimina a los 400 días. El Datacurso AI Provider borra y exporta esos registros mediante la API de privacidad de Moodle. El libro de créditos de la tienda de licencias se conserva mientras exista la licencia; su acceso o supresión se solicita al soporte de Datacurso en https://shop.datacurso.com. El seudónimo del usuario es el mismo que el Datacurso AI Provider usa para todos los complementos de IA de Datacurso, por lo que las solicitudes de acceso y supresión identifican al usuario mediante ese mismo seudónimo.';
$string['privacy:metadata:aiservice:certname'] = 'El nombre del certificado sobre el que se redacta la publicación.';
$string['privacy:metadata:aiservice:coursename'] = 'El nombre del curso al que pertenece el certificado.';
$string['privacy:metadata:aiservice:lang'] = 'El idioma del usuario que solicita la generación, para redactar el texto en ese idioma.';
$string['privacy:metadata:aiservice:organizationname'] = 'El nombre de la organización emisora configurado por el administrador del sitio.';
$string['privacy:metadata:aiservice:sitedata'] = 'El identificador del sitio y su URL utilizados para autorizar la solicitud.';
$string['privacy:metadata:aiservice:socialmedia'] = 'La red social para la que se redacta la publicación, elegida por el usuario.';
$string['privacy:metadata:aiservice:userid'] = 'Un seudónimo del usuario que solicita la generación, propio de este sitio y derivado de su identificador. El Datacurso AI Provider lo pone en lugar del identificador de usuario de Moodle antes de que la solicitud salga del sitio, de modo que el identificador real nunca se envía. Es el mismo seudónimo que el Datacurso AI Provider usa para todos los complementos de IA de Datacurso.';
$string['privacy:metadata:linkedin'] = 'Datos de la credencial enviados a LinkedIn cuando el usuario comparte el certificado en su perfil. Los datos solo viajan cuando el usuario abre el enlace para compartir, y LinkedIn pasa a ser el responsable de lo que el usuario añade a su perfil. LinkedIn los conserva mientras el usuario los mantenga en su perfil, según su política de privacidad, y el usuario puede quitarlos en cualquier momento. Las solicitudes de acceso o supresión se dirigen a LinkedIn según su política de privacidad en https://www.linkedin.com/legal/privacy-policy.';
$string['privacy:metadata:linkedin:certificationname'] = 'El nombre de la certificación que se añade al perfil de LinkedIn.';
$string['privacy:metadata:linkedin:credentialcode'] = 'El código de credencial de la emisión del certificado.';
$string['privacy:metadata:linkedin:expirationdate'] = 'El mes y el año en que vence el certificado, cuando tiene fecha de vencimiento.';
$string['privacy:metadata:linkedin:issuedate'] = 'El mes y el año de emisión del certificado.';
$string['privacy:metadata:linkedin:organizationid'] = 'El identificador numérico de la organización de LinkedIn configurado por el administrador del sitio.';
$string['privacy:metadata:linkedin:verificationlink'] = 'El enlace público de verificación del certificado.';
$string['providerlimit_active'] = 'El Proveedor de IA Datacurso limita este complemento a {$a->limit} créditos por usuario cada {$a->window}.';
$string['providerlimit_assistantoff'] = 'El asistente de IA está desactivado, así que ninguna generación puede consumir créditos de IA. Cuando esté activado, los servicios de IA de Datacurso limitan por defecto a cada usuario a 5 solicitudes por hora.';
$string['providerlimit_configure'] = 'Configurar el límite de uso del proveedor';
$string['providerlimit_creditonly'] = 'El límite de créditos cuenta los créditos solo después de que la IA responde, por lo que varias solicitudes enviadas a la vez por un mismo usuario pueden aceptarse todas y superarlo. El Proveedor de IA Datacurso instalado no tiene el límite de solicitudes, que el servicio cuenta antes de generar: actualícelo a la versión 1.10.3 o posterior.';
$string['providerlimit_creditonly_title'] = 'Las solicitudes simultáneas pueden superar el límite de créditos';
$string['providerlimit_missing'] = 'El Proveedor de IA Datacurso instalado no tiene el límite de solicitudes que aplica el servicio. Cada generación consume créditos de IA de la licencia y un usuario con un certificado emitido puede llamar directamente y de forma repetida al servicio web de generación. Actualice el proveedor a la versión 1.10.3 o posterior.';
$string['providerlimit_missing_title'] = 'Los créditos de IA no están protegidos';
$string['providerlimit_notice'] = 'Límite de uso del asistente de IA';
$string['providerlimit_requests_active'] = 'Los servicios de IA de Datacurso limitan este complemento a {$a->limit} solicitudes por usuario cada {$a->window}. Cada solicitud se cuenta antes de generar nada.';
$string['sharecompleted']    = 'Compartido en LinkedIn correctamente.';
$string['shareinstruction'] = '¡Celebra tu logro! Haz clic a continuación para mostrar tu certificado en LinkedIn y contarle a tu red sobre tu éxito:';
$string['sharenowavailable'] = 'Tu certificado ya está emitido, así que ya puedes compartirlo en LinkedIn.';
$string['sharesubtitle']     = 'Publicaremos un enlace verificable de tu certificado.';
$string['sharetitle']        = 'Comparte tu logro en LinkedIn';
$string['socialcert:useaiassistant'] = 'Usar el asistente de IA para redactar el texto de la publicación';
$string['socialcert:viewsharepanel'] = 'Ver el panel para compartir el certificado en redes sociales';
$string['verifywarning'] = 'La verificación de certificados está desactivada, por lo que el enlace publicado en LinkedIn no será verificable por terceros.';
$string['whatsharelabel']    = '¿Qué compartimos?';
