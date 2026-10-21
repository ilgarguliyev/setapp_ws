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

$lang['db_invalid_connection_str'] = 'Kan nie die databasisinstellings bepaal op grond van die verbindingsstring wat u ingedien het nie.';
$lang['db_unable_to_connect'] = 'Kan nie verbinding maak met u databasisbediener met behulp van die verstrekte instellings nie.';
$lang['db_unable_to_select'] = 'Kan nie die gespesifiseerde databasis kies nie: %s';
$lang['db_unable_to_create'] = 'Kan nie die gespesifiseerde databasis skep nie: %s';
$lang['db_invalid_query'] = 'Die navraag wat u ingedien het, is nie geldig nie.';
$lang['db_must_set_table'] = 'U moet die databasistabel instel om saam met u navraag te gebruik.';
$lang['db_must_use_set'] = 'U moet die "set" -metode gebruik om\'n inskrywing op te dateer.';
$lang['db_must_use_index'] = 'U moet\'n indeks spesifiseer om aan te pas vir groepopdaterings.';
$lang['db_batch_missing_index'] = 'Die gespesifiseerde indeks ontbreek in een of meer rye wat vir groepopdatering ingedien is.';
$lang['db_must_use_where'] = 'Opdaterings word nie toegelaat nie, tensy dit\'n "where" -klousule bevat.';
$lang['db_del_must_use_where'] = 'Verwyderings word nie toegelaat nie, tensy dit\'n "where" of "like" klousule bevat.';
$lang['db_field_param_missing'] = 'Om die velde te gaan haal, is die naam van die tabel as parameter nodig.';
$lang['db_unsupported_function'] = 'Hierdie funksie is nie beskikbaar vir die databasis wat u gebruik nie.';
$lang['db_transaction_failure'] = 'Transaksie mislukking: terugvoer uitgevoer.';
$lang['db_unable_to_drop'] = 'Kan nie die gespesifiseerde databasis laat vaar nie.';
$lang['db_unsupported_feature'] = 'Nie-ondersteunde kenmerk van die databasisplatform wat u gebruik.';
$lang['db_unsupported_compression'] = 'Die lêerkompressie-formaat wat u gekies het, word nie deur u bediener ondersteun nie.';
$lang['db_filepath_error'] = 'Kan nie data skryf na die lêerpad wat u ingedien het nie.';
$lang['db_invalid_cache_path'] = 'Die kaspad wat u ingedien het, is nie geldig of skryfbaar nie.';
$lang['db_table_name_required'] = '\'N Tabelnaam is nodig vir die bewerking.';
$lang['db_column_name_required'] = '\'N Kolomnaam is nodig vir die bewerking.';
$lang['db_column_definition_required'] = '\'N Kolomdefinisie is nodig vir die bewerking.';
$lang['db_unable_to_set_charset'] = 'Kan nie kliëntverbinding-karakterset stel nie: %s';
$lang['db_error_heading'] = '\'N Databasisfout het voorgekom';
