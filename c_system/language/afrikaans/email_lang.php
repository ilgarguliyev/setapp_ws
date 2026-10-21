<?php
/**
 * CodeIgniter
 *
 * An open source application development framework for PHP
 *
 * This content is released under the MIT License (MIT)
 *
 * Copyright (c) 2014 - 2017, British Columbia Institute of Technology
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 *
 * @package	CodeIgniter
 * @author	EllisLab Dev Team
 * @copyright	Copyright (c) 2008 - 2014, EllisLab, Inc. (https://ellislab.com/)
 * @copyright	Copyright (c) 2014 - 2017, British Columbia Institute of Technology (http://bcit.ca/)
 * @license	http://opensource.org/licenses/MIT	MIT License
 * @link	https://codeigniter.com
 * @since	Version 1.0.0
 * @filesource
 */
defined('BASEPATH') OR exit('No direct script access allowed');

$lang['email_must_be_array'] = 'Die e-pos validering metode moet in \'n skikking geslaag word.';
$lang['email_invalid_address'] = 'Ongeldige e-posadres: %s';
$lang['email_attachment_missing'] = 'Kan nie die volgende e-posaanhangsel opspoor nie: %s';
$lang['email_attachment_unreadable'] = 'Kan nie hierdie aanhegsel oopmaak nie: %s';
$lang['email_no_from'] = 'Kan nie e-pos stuur sonder \'n "From" -opskrif nie.';
$lang['email_no_recipients'] = 'U moet ontvangers insluit: To, CC or Bcc';
$lang['email_send_failure_phpmail'] = 'Kan nie e-pos met PHP-pos stuur nie (). U bediener is miskien nie ingestel om e-pos met hierdie metode te stuur nie.';
$lang['email_send_failure_sendmail'] = 'Kan nie e-pos met PHP Sendmail stuur nie. U bediener is miskien nie ingestel om e-pos met hierdie metode te stuur nie.';
$lang['email_send_failure_smtp'] = 'Kan nie e-pos met PHP SMTP stuur nie. U bediener is miskien nie ingestel om e-pos met hierdie metode te stuur nie.';
$lang['email_sent'] = 'U boodskap is suksesvol gestuur met behulp van die volgende protokol: %s';
$lang['email_no_socket'] = 'Kan nie \'n aansluiting vir Sendmail oopmaak nie. Gaan asseblief die instellings na.';
$lang['email_no_hostname'] = 'U het nie \'n SMTP-gasheernaam gespesifiseer nie.';
$lang['email_smtp_error'] = 'Die volgende SMTP-fout is teëgekom: %s';
$lang['email_no_smtp_unpw'] = 'Fout: u moet \'n SMTP-gebruikersnaam en -wagwoord toewys.';
$lang['email_failed_smtp_login'] = 'Kon nie AUTH LOGIN-opdrag stuur nie. Fout: %s';
$lang['email_smtp_auth_un'] = 'Kon nie gebruikersnaam verifieer nie. Fout: %s';
$lang['email_smtp_auth_pw'] = 'Kon nie wagwoord verifieer nie. Fout: %s';
$lang['email_smtp_data_failure'] = 'Kan nie data stuur nie: %s';
$lang['email_exit_status'] = 'Verlaat statuskode: %s';
