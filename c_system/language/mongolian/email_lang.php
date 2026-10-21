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

$lang['email_must_be_array'] = 'Имэйлийг баталгаажуулах аргыг массиваар дамжуулах ёстой.';
$lang['email_invalid_address'] = 'Xүчингүй мэйл хаяг: %s';
$lang['email_attachment_missing'] = 'Дараах имэйлийн хавсралтыг олох боломжгүй байна: %s';
$lang['email_attachment_unreadable'] = 'Энэ хавсралтыг нээх боломжгүй байна: %s';
$lang['email_no_from'] = '"From" толгойгүй имэйл илгээх боломжгүй.';
$lang['email_no_recipients'] = 'Та хүлээн авагчдыг оруулах ёстой: To, Cc, эсвэл Bcc';
$lang['email_send_failure_phpmail'] = 'PHP mail ашиглан имэйл илгээх боломжгүй байна (). Энэ аргыг ашиглан таны сервер мэйл илгээхээр тохируулагдаагүй байж магадгүй юм.';
$lang['email_send_failure_sendmail'] = 'PHP Sendmail ашиглан имэйл илгээх боломжгүй. Энэ аргыг ашиглан таны сервер мэйл илгээхээр тохируулагдаагүй байж магадгүй юм.';
$lang['email_send_failure_smtp'] = 'PHP SMTP ашиглан имэйл илгээх боломжгүй. Энэ аргыг ашиглан таны сервер мэйл илгээхээр тохируулагдаагүй байж магадгүй юм.';
$lang['email_sent'] = 'Дараах протоколыг ашиглан таны зурвас амжилттай илгээгдэв: %s';
$lang['email_no_socket'] = 'Sendmail руу залгуурыг нээх боломжгүй байна. Тохиргоог шалгана уу.';
$lang['email_no_hostname'] = 'Та SMTP хостын нэрийг заагаагүй байна.';
$lang['email_smtp_error'] = 'Дараах SMTP алдаа гарлаа: %s';
$lang['email_no_smtp_unpw'] = 'Алдаа: Та SMTP хэрэглэгчийн нэр, нууц үгийг өгөх ёстой.';
$lang['email_failed_smtp_login'] = 'AUTH LOGIN командыг илгээж чадсангүй. Алдаа: %s';
$lang['email_smtp_auth_un'] = 'Хэрэглэгчийн нэрийг баталгаажуулж чадсангүй. Алдаа: %s';
$lang['email_smtp_auth_pw'] = 'Нууц үгийг баталгаажуулж чадсангүй. Алдаа: %s';
$lang['email_smtp_data_failure'] = 'Өгөгдөл илгээх боломжгүй байна: %s';
$lang['email_exit_status'] = 'Статусын кодоос гарах: %s';
