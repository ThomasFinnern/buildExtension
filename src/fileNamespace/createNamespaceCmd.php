<?php

namespace Finnern\BuildExtension\src\fileNamespace;

require_once '../autoload/autoload.php';

use Finnern\tasksLib\src\tasksLib\commandLineLib;
use Finnern\tasksLib\src\tasksLib\task;


$HELP_MSG = <<<EOT
    >>>
    class createNamespace

    Reads file, exchanges one 'copyright' line for actual year part (second year in line)
    Standard replace text is actual year
    <<<
    EOT;


/*================================================================================
main (used from command line)
================================================================================*/

$optDefinition    = "f:t:s:y:o:h12345";
$isPrintArguments = false;

[$inArgs, $options] = commandLineLib::argsAndOptions($argv, $optDefinition, $isPrintArguments);

$LeaveOut_01 = true;
$LeaveOut_02 = true;
$LeaveOut_03 = true;
$LeaveOut_04 = true;
$LeaveOut_05 = true;

/*--------------------------------------------
variables
--------------------------------------------*/

$tasksLine = ' task:createNamespace' //    . ' /srcRoot="../../testData"'
    . ' /srcRoot="../../../RSGallery2_J4"' . ' /includeExt="php"'
//    . ' /srcRoot="./../../RSGallery2_J4/administrator/components/com_rsgallery2/tmpl/develop"'
//    . ' /isNoRecursion=true'
    . ' /isLogOnly=true' . ' /isLogDev=true' //    . ' /isForceExtensionId="..."'
    . ' /company=Rsgallery2' //    . ' /company=Joomgallery'
    . ' /extensionType=Component' //    . ' /extensionType=Component'
    . ' /extensionName=Rsgallery2'
//    . ' /extensionName=Joomgallery'
//    . ' /rootPath=d:\Entwickl\2025\_gitHub\buildExtension\testData'
    . ' /rootPath=d:\Entwickl\2025\_gitHub\RSGallery2_J4'
//    . '     . ' /rootPath=e:\wamp64\www\joomla5x'
//    . '     . ' /rootPath=e:\wamp64\www\joomla5x'

    . ' /isCompare=true' . ' 	// /isForce=true'

    . ' /excludeFolderList=modules' . ' /excludeFolderList=plugins' . ' /excludeFolderList=media' . ' /excludeFolderList=.git' . ' /excludeFolderList=.idea'//    . ' /s='
;
// $tasksLine="";

// $srcRoot = './../../RSGallery2_J4/administrator/components/com_rsgallery2/tmpl/develop';
// $srcRoot = './../../RSGallery2_J4';
$srcRoot       = '';
$isNoRecursion = true;

// $licenseText = "GNU General Public License version 2 or later;";
// $this->license = "http://www.gnu.org/copyleft/gpl.html GNU/GPL";
$yearText = '';

// $taskFile="./encloseAll_jexec_Files.tsk";
// $taskFile="./build_Develop.tsk";
// $taskFile="./build_release.tsk";
// $taskFile = "";
// $taskFile = '../../J_LangMan4ExtDevProject/.buildPHP/encloseAll_jexec_Files.tsk';
// $taskFile = '../tsk_file_examples/encloseAll_jexec_Files.tsk';
// $taskFile = '../tsk_file_examples/encloseAll_jexec_Files_JG.tsk';

//$optionFile = '';
//$optionFile = 'xTestOptionFile.opt';
//$optionFiles [] = '..\options_version_tsk\build_develop.opt';
//$optionFiles [] = '..\options_version_tsk\build_step.opt';
//$optionFiles [] = '..\options_version_tsk\build_fix.opt';
//$optionFiles [] = '..\options_version_tsk\build_release.opt';
//$optionFiles [] = '..\options_version_tsk\build_major.opt

// tasks given on the command line replace the debug settings above
if (isset($options['t']) || isset($options['f']))
{
    $tasksLine = '';
    $taskFile  = '';
}

foreach ($options as $idx => $option)
{
    print ("idx: " . $idx . PHP_EOL);
    print ("option: " . $option . PHP_EOL);

    switch ($idx)
    {
        case 't':
            $tasksLine = $option;
            break;

        case 'f':
            $taskFile = $option;
            break;

        case 's':
            $srcRoot = $option;
            break;

        case 'o':
            $optionFiles[] = $option;
            break;

        case "h":
            exit($HELP_MSG);

        case "1":
            $LeaveOut_01 = true;
            print("LeaveOut_01");
            break;
        case "2":
            $LeaveOut_02 = true;
            print("LeaveOut__02");
            break;
        case "3":
            $LeaveOut_03 = true;
            print("LeaveOut__03");
            break;
        case "4":
            $LeaveOut_04 = true;
            print("LeaveOut__04");
            break;
        case "5":
            $LeaveOut_05 = true;
            print("LeaveOut__05");
            break;

        default:
            print("Option not supported '" . $option . "'");
            break;
    }
}

/*--------------------------------------------------
   collect task
--------------------------------------------------*/

// for start / end diff
$start = commandLineLib::print_header($options, $inArgs);

//--- create class object ---------------------------------

$task = new task();

//--- extract tasks from string or file ---------------------------------

if (!empty ($taskFile))
{
    $testTask = $task->extractTaskFromFile($taskFile);
    //if (empty ($task->name)) {
    //    print ("!!! Error on function extractTaskFromFile:" // . $hasError
    //        . ' Task file: ' . $taskFile);
    //    $hasError = -301;
    //}
}
else
{
    $testTask = $task->extractTaskFromString($tasksLine);
    //if (empty ($task->name)) {
    //    print ("!!! Error on function extractTaskFromString:" . $hasError
    //        . ' tasksLine: ' . $tasksLine . PHP_EOL);
    //    $hasError = -302;
    //}
}

print ($task->text());

/*--------------------------------------------------
   execute task
--------------------------------------------------*/

if (empty ($hasError))
{

    $oEncloseAll_jexec_FilesLines = new createNamespaceFiles();

    //--- assign tasks ---------------------------------

    $hasError = $oEncloseAll_jexec_FilesLines->assignTask($task);
    if ($hasError)
    {
        print ("!!! Error on function assignTask:" . $hasError . PHP_EOL);
    }

    //--- execute tasks ---------------------------------

    if (!$hasError)
    {
        $hasError = $oEncloseAll_jexec_FilesLines->execute();
        if ($hasError)
        {
            print ("!!! Error on function execute:" . $hasError . PHP_EOL);
        }
    }

    print ($oEncloseAll_jexec_FilesLines->text() . PHP_EOL);
}

commandLineLib::print_end($start);

print ("--- end  ---" . PHP_EOL);

