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

$lang['db_invalid_connection_str'] = 'Таны оруулсан холболтын мөр дээр үндэслэн мэдээллийн баазын тохиргоог тодорхойлох боломжгүй байна.';
$lang['db_unable_to_connect'] = 'Өгөгдсөн тохиргоог ашиглан өгөгдлийн сангийн сервертэйгээ холбогдох боломжгүй байна.';
$lang['db_unable_to_select'] = 'Тодорхой өгөгдлийн санг сонгох боломжгүй байна: %s';
$lang['db_unable_to_create'] = 'Тодорхой өгөгдлийн сан үүсгэх боломжгүй: %s';
$lang['db_invalid_query'] = 'Таны оруулсан асуулт хүчингүй байна.';
$lang['db_must_set_table'] = 'Та мэдээллийн сангийн хүснэгтийг өөрийн асуулгад ашиглахаар тохируулах ёстой.';
$lang['db_must_use_set'] = 'Оролтыг шинэчлэхийн тулд та "set" аргыг ашиглах ёстой.';
$lang['db_must_use_index'] = 'Багцын шинэчлэлтэд тохирох индексийг зааж өгөх ёстой.';
$lang['db_batch_missing_index'] = 'Багц шинэчлэхэд ирүүлсэн нэг буюу хэд хэдэн мөрөнд заасан индекс байхгүй байна.';
$lang['db_must_use_where'] = 'Хэрэв "where" гэсэн өгүүлбэр агуулаагүй бол шинэчлэхийг зөвшөөрөхгүй.';
$lang['db_del_must_use_where'] = 'Хэрэв "where" эсвэл "like" гэсэн өгүүлбэр агуулаагүй бол устгахыг зөвшөөрөхгүй.';
$lang['db_field_param_missing'] = 'Талбаруудыг авахын тулд хүснэгтийн нэрийг параметр болгон шаарддаг.';
$lang['db_unsupported_function'] = 'Энэ функцийг таны ашиглаж буй мэдээллийн санд ашиглах боломжгүй.';
$lang['db_transaction_failure'] = 'Гүйлгээний доголдол: Буцах ажиллагааг гүйцэтгэсэн.';
$lang['db_unable_to_drop'] = 'Тодорхой өгөгдлийн санг хаях боломжгүй.';
$lang['db_unsupported_feature'] = 'Таны ашиглаж буй мэдээллийн баазын платформын дэмжигдээгүй шинж чанар.';
$lang['db_unsupported_compression'] = 'Таны сонгосон файл шахалтын форматыг таны сервер дэмждэггүй.';
$lang['db_filepath_error'] = 'Таны оруулсан файлын зам руу өгөгдөл бичих боломжгүй байна.';
$lang['db_invalid_cache_path'] = 'Таны оруулсан кэшийн зам буруу эсвэл бичих боломжгүй байна.';
$lang['db_table_name_required'] = 'Тухайн үйл ажиллагаанд хүснэгтийн нэр шаардлагатай болно.';
$lang['db_column_name_required'] = 'Тухайн үйл ажиллагаанд баганын нэр шаардлагатай болно.';
$lang['db_column_definition_required'] = 'Тухайн үйл ажиллагаанд баганын тодорхойлолт шаардлагатай.';
$lang['db_unable_to_set_charset'] = 'Клиент холболтын тэмдэгтийн багцыг тохируулах боломжгүй байна: %s';
$lang['db_error_heading'] = 'Мэдээллийн сангийн алдаа гарлаа';
