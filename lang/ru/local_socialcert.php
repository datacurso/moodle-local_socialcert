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

$string['ai_actioncall'] = 'Создайте профессиональный текст для публикации в LinkedIn одним кликом';
$string['ai_field_heading'] = 'Текст публикации';
$string['aiassistant_enabled'] = 'Включить ИИ-помощника';
$string['aiassistant_enabled_desc'] = 'Показывает карточку ИИ, которая составляет публикацию для LinkedIn. Если параметр отключён, отображается только вариант «Поделиться в LinkedIn». Каждая генерация расходует ИИ-кредиты лицензии. ИИ-сервисы Datacurso по умолчанию ограничивают каждого пользователя 5 ИИ-запросами в час для этого плагина. Администратор может задать только более строгий лимит на странице настроек плагина в Провайдере ИИ Datacurso.';
$string['aiassistantdisabled'] = 'ИИ-помощник отключён на этом сайте.';
$string['ailogoalt'] = 'Логотип Datacurso';
$string['airegionlabel'] = 'ИИ-помощник для подготовки публикации';
$string['airesponsebtn'] = 'Активировать ИИ';
$string['avatarlabel'] = 'Фотография профиля {$a}';
$string['buttonlabelshare'] = 'Поделиться в LinkedIn';
$string['certerror'] = "Вам необходимо иметь выданный сертификат, прежде чем вы сможете поделиться им в LinkedIn.";
$string['certerrordownload'] = 'Сначала получите сертификат: скачайте его на этой странице, чтобы им можно было поделиться в LinkedIn.';
$string['certerrornoorg'] = 'Публикация в LinkedIn пока недоступна: администратор сайта должен указать ID организации.';
$string['certificate_url'] = 'Ссылка';
$string['certificateimage'] = 'certificate.png';
$string['checkproviderratelimit'] = 'Лимит использования помощника «Публикация сертификата с ИИ»';
$string['checkproviderratelimit_assistantoff'] = 'ИИ-помощник отключён, поэтому ни одна генерация не может расходовать ИИ-кредиты.';
$string['checkproviderratelimit_creditonly'] = 'ИИ-помощник включён, а к этому плагину применяется только лимит кредитов: одновременные запросы одного пользователя могут его превысить. В установленном Провайдере ИИ Datacurso нет лимита запросов, который применяет сервис: обновите его до версии 1.10.3 или новее.';
$string['checkproviderratelimit_details'] = 'Плагин «Публикация сертификата с ИИ» не считает запросы сам: их считают ИИ-сервисы Datacurso с лимитом по умолчанию 5 запросов на пользователя в час, который действует, даже если его отключить в Moodle. Администратор может задать только более строгий лимит на странице настроек провайдера. Каждая генерация ИИ-помощника расходует кредиты лицензии провайдера. Эта проверка только информирует: она никогда не блокирует помощника.';
$string['checkproviderratelimit_error'] = 'ИИ-помощник включён, а к этому плагину не применяется никакой лимит использования: ИИ-кредиты могут расходоваться без ограничений. В установленном Провайдере ИИ Datacurso нет лимита запросов, который применяет сервис: обновите его до версии 1.10.3 или новее.';
$string['copyarticlebuttontext'] = 'Скопировать публикацию LinkedIn';
$string['copyconfirmation'] = 'Скопировано ✔';
$string['copyfailed'] = 'Не удалось скопировать текст: браузер заблокировал доступ к буферу обмена. Выделите текст и скопируйте его вручную.';
$string['copytextlabel'] = 'Скопировать созданный текст';
$string['description'] = 'Позволяет пользователю поделиться своим сертификатом напрямую в LinkedIn.';
$string['errorcredits'] = 'Недостаточно кредитов ИИ. Перейдите в раздел <a href="https://shop.datacurso.com/index.php?m=tokens_manager" target="_blank">Управление кредитами</a> в магазине Datacurso, чтобы выделить или приобрести больше кредитов. Или свяжитесь с вашим администратором.';
$string['errorgeneric'] = 'При создании контента произошла ошибка. Пожалуйста, попробуйте позже.';
$string['errorlicense'] = 'Ваша лицензия не имеет права выполнять этот запрос. Управляйте своими лицензиями и кредитами в разделе <a href="https://shop.datacurso.com/index.php?m=tokens_manager" target="_blank">Управление кредитами</a> в магазине Datacurso.';
$string['errorproviderdisabled'] = 'Помощник ИИ недоступен, так как поставщик ИИ Datacurso отключён на этом сайте. Обратитесь к администратору сайта.';
$string['eventaitextgenerated'] = 'Текст публикации создан с помощью ИИ';
$string['eventcertificateshared'] = 'Сертификат опубликован в социальной сети';
$string['generating'] = 'Генерация…';
$string['invalidcmid'] = 'Идентификатор элемента курса в запросе некорректен.';
$string['invalidsocialmedia'] = 'Запрошенная социальная сеть не поддерживается помощником.';
$string['linkcertbuttontext'] = 'Поделиться в LinkedIn';
$string['linktext'] = 'Ссылка на сертификат';
$string['nocertificateissued'] = 'Чтобы создать текст публикации, в этом элементе курса требуется выданный сертификат.';
$string['noissue'] = 'У вас пока нет выданного сертификата для этого курса.';
$string['notacertificateactivity'] = 'Запрошенный элемент курса не является настраиваемым сертификатом.';
$string['nothingtoshare'] = 'Для этого сертификата пока нечем поделиться.';
$string['organizationid'] = 'ID организации LinkedIn';
$string['organizationid_desc'] = 'Числовой идентификатор компании или организации, используемый функцией LinkedIn Add-to-Profile. Оставьте поле пустым, чтобы отключить до настройки.';
$string['organizationname'] = 'Название организации в LinkedIn';
$string['organizationname_desc'] = 'Название организации, отображаемое в LinkedIn. Должно точно соответствовать тому, как оно указано на LinkedIn. Оставьте поле пустым, чтобы отключить до настройки.';
$string['pluginname'] = 'Публикация сертификата с ИИ';
$string['popupblocked'] = 'Разрешите всплывающие окна, чтобы продолжить.';
$string['privacy:metadata'] = 'Плагин Share Certificate AI не хранит никаких персональных данных в базе данных сайта. Он отправляет данные внешним сервисам, указанным ниже, в том числе псевдоним, который Datacurso AI Provider использует вместо идентификатора пользователя.';
$string['privacy:metadata:aiservice'] = 'Данные сертификата и курса, отправляемые в ИИ-сервис Datacurso для составления текста публикации. Data Curso LLC обрабатывает эти данные от имени сайта в соответствии со своими условиями обработки данных через Datacurso AI Provider. Сервис не хранит текст запроса; хранение у внешнего поставщика языковой модели определяется его собственными условиями. Сохраняемые записи связаны с псевдонимом пользователя: счётчики лимитов — до конца их периода, запросы без действительной подписи — 90 дней, а сведения о расходе через 90 дней лишаются псевдонима и через 400 дней удаляются. Datacurso AI Provider удаляет и экспортирует эти записи через API конфиденциальности Moodle. Журнал кредитов магазина лицензий хранится, пока существует лицензия; доступ к нему или его удаление запрашивается у поддержки Datacurso по адресу https://shop.datacurso.com. Псевдоним пользователя тот же, который Datacurso AI Provider использует для всех ИИ-плагинов Datacurso, поэтому запросы на доступ и удаление определяют пользователя по этому же псевдониму.';
$string['privacy:metadata:aiservice:certname'] = 'Название сертификата, о котором составляется публикация.';
$string['privacy:metadata:aiservice:coursename'] = 'Название курса, к которому относится сертификат.';
$string['privacy:metadata:aiservice:lang'] = 'Язык пользователя, запрашивающего генерацию, чтобы текст был написан на этом языке.';
$string['privacy:metadata:aiservice:organizationname'] = 'Название организации-эмитента, указанное администратором сайта.';
$string['privacy:metadata:aiservice:sitedata'] = 'Идентификатор сайта и URL сайта, используемые для авторизации запроса.';
$string['privacy:metadata:aiservice:socialmedia'] = 'Социальная сеть, для которой пишется публикация, выбранная пользователем.';
$string['privacy:metadata:aiservice:userid'] = 'Псевдоним пользователя, запрашивающего генерацию, свой для этого сайта и производный от его идентификатора. Datacurso AI Provider подставляет его вместо идентификатора пользователя Moodle до того, как запрос покинет сайт, поэтому настоящий идентификатор никогда не отправляется. Это тот же псевдоним, который Datacurso AI Provider использует для всех ИИ-плагинов Datacurso.';
$string['privacy:metadata:linkedin'] = 'Данные сертификата, отправляемые в LinkedIn, когда пользователь делится сертификатом в своём профиле. Данные передаются только когда пользователь открывает ссылку для публикации, и LinkedIn становится ответственным за то, что пользователь добавляет в профиль. LinkedIn хранит их, пока пользователь сохраняет их в профиле, согласно своей политике конфиденциальности, и пользователь может удалить их в любой момент. Запросы на доступ или удаление направляются в LinkedIn согласно его политике конфиденциальности по адресу https://www.linkedin.com/legal/privacy-policy.';
$string['privacy:metadata:linkedin:certificationname'] = 'Название сертификации, добавляемой в профиль LinkedIn.';
$string['privacy:metadata:linkedin:credentialcode'] = 'Код удостоверения выданного сертификата.';
$string['privacy:metadata:linkedin:expirationdate'] = 'Месяц и год окончания срока действия сертификата, если он указан.';
$string['privacy:metadata:linkedin:issuedate'] = 'Месяц и год выдачи сертификата.';
$string['privacy:metadata:linkedin:organizationid'] = 'Числовой идентификатор организации LinkedIn, указанный администратором сайта.';
$string['privacy:metadata:linkedin:verificationlink'] = 'Публичная ссылка для проверки сертификата.';
$string['providerlimit_active'] = 'Провайдер ИИ Datacurso ограничивает этот плагин до {$a->limit} кредитов на пользователя за {$a->window}.';
$string['providerlimit_assistantoff'] = 'ИИ-помощник отключён, поэтому ни одна генерация не может расходовать ИИ-кредиты. Когда он включён, ИИ-сервисы Datacurso по умолчанию ограничивают каждого пользователя 5 запросами в час.';
$string['providerlimit_configure'] = 'Настроить лимит использования провайдера';
$string['providerlimit_creditonly'] = 'Лимит кредитов учитывает кредиты только после ответа ИИ, поэтому несколько запросов, отправленных одним пользователем одновременно, могут быть приняты все и превысить лимит. В установленном Провайдере ИИ Datacurso нет лимита запросов, который сервис учитывает до генерации: обновите его до версии 1.10.3 или новее.';
$string['providerlimit_creditonly_title'] = 'Одновременные запросы могут превысить лимит кредитов';
$string['providerlimit_missing'] = 'В установленном Провайдере ИИ Datacurso нет лимита запросов, который применяет сервис. Каждая генерация расходует ИИ-кредиты лицензии, а пользователь с выданным сертификатом может напрямую и многократно вызывать веб-службу генерации. Обновите провайдер до версии 1.10.3 или новее.';
$string['providerlimit_missing_title'] = 'ИИ-кредиты не защищены';
$string['providerlimit_notice'] = 'Лимит использования ИИ-помощника';
$string['providerlimit_requests_active'] = 'ИИ-сервисы Datacurso ограничивают этот плагин: запросов на пользователя — {$a->limit}, период — {$a->window}. Каждый запрос учитывается до начала генерации.';
$string['sharecompleted'] = 'Публикация в LinkedIn завершена.';
$string['shareinstruction'] = 'Отпразднуйте своё достижение! Нажмите ниже, чтобы показать свой сертификат в LinkedIn и поделиться успехом с вашей сетью:';
$string['sharenowavailable'] = 'Ваш сертификат выдан, теперь вы можете поделиться им в LinkedIn.';
$string['sharesubtitle'] = 'Мы опубликуем проверяемую ссылку на ваш сертификат.';
$string['sharetitle'] = 'Поделитесь своим достижением в LinkedIn';
$string['socialcert:useaiassistant'] = 'Использовать ИИ-помощник для подготовки текста публикации';
$string['socialcert:viewsharepanel'] = 'Просматривать панель публикации сертификата в социальных сетях';
$string['verifywarning'] = 'Проверка сертификатов отключена, поэтому опубликованную в LinkedIn ссылку третьи лица не смогут проверить.';
$string['whatsharelabel'] = 'Что мы публикуем?';
