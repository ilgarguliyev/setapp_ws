<?php 
/**
 * System messages translation for CodeIgniter(tm)
 *
 * @author	CodeIgniter community
 * @author	Jeroen van der Gulik
 * @copyright	Copyright (c) 2014-2019, British Columbia Institute of Technology (https://bcit.ca/)
 * @license	http://opensource.org/licenses/MIT	MIT License
 * @link	https://codeigniter.com
 */
defined('BASEPATH') OR exit('No direct script access allowed');

$lang['db_invalid_connection_str'] 	= 'לא ניתן לקבוע את הגדרות מסד נתונים מבוסס על במחרוזת החיבור ששלחת.';
$lang['db_unable_to_connect'] 		= 'לא ניתן להתחבר אל שרת מסד הנתונים שלך באמצעות הגדרות אשר סופקו.';
$lang['db_unable_to_select'] 		= 'לא ניתן לבחור את מסד הנתונים שצוין: %s';
$lang['db_unable_to_create'] 		= 'אין אפשרות ליצור את מסד הנתונים שצוין: %s';
$lang['db_invalid_query'] 			= 'השאילתה ששלחת אינה חוקית.';
$lang['db_must_set_table'] 			= 'עליך להגדיר את הטבלה במסד הנתונים כדי להשתמש עם השאילתה שלך.';
$lang['db_must_use_set'] 			= 'עליך להשתמש בשיטה "SET" כדי לעדכן ערך.';
$lang['db_must_use_index'] 		= 'אתה חייב לציין אינדקס בהתאם לעדכונים אצווה.';
$lang['db_batch_missing_index'] 		= 'שורה אחת או יותר הוגשה עבור עדכון בקבוצה הוא חסר את האינדקס שצוין.';
$lang['db_must_use_where'] 		= 'אין לעדכן אלא אם הם מכילים סעיף "איפה". ';
$lang['db_del_must_use_where'] 		= 'אסור למחוק אלא אם הם מכילים סעיף "היכן" או "אהבתי".';
$lang['db_field_param_missing'] 		= 'כדי להביא שדות נדרש שם הטבלה כפרמטר.';
$lang['db_unsupported_function'] 		= 'תכונה זו אינה זמינה עבור מסד הנתונים שבו אתה משתמש.';
$lang['db_transaction_failure'] 		= 'כשל בעסקה: החזרה בוצעה.';
$lang['db_unable_to_drop'] 			= 'לא ניתן להוריד את מסד הנתונים שצוין.';
$lang['db_unsuported_feature'] 		= 'תכונה לא נתמכת של פלטפורמת מסד הנתונים שבה אתה משתמש.';
$lang['db_unsuported_compression'] 	= 'השרת שלך אינו תומך בפורמט דחיסת הקבצים שבחרת.';
$lang['db_filepath_error'] 			= 'לא ניתן לכתוב נתונים לנתיב הקבצים ששלחת.';
$lang['db_invalid_cache_path'] 		= 'נתיב המטמון ששלחת אינו חוקי או ניתן לכתיבה.';
$lang['db_table_name_required'] 		= 'לשם פעולה זו נדרש שם טבלה.';
$lang['db_column_name_required'] 	= 'לשם כך נדרשת שם עמודה.';
$lang['db_column_definition_required'] 	= 'נדרשת הגדרת עמודה לפעולה זו.';
$lang['db_unable_to_set_charset'] 	= 'לא ניתן להגדיר קבוצת תווים של חיבור לקוח: %s';
$lang['db_error_heading'] 			= 'התרחשה שגיאת מסד הנתונים ';
