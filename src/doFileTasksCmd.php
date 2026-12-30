<?php

namespace Finnern\BuildExtension\src;

require_once 'autoload/autoload.php';

use Finnern\BuildExtension\src\tasksLib\commandLineLib;
use Finnern\BuildExtension\src\tasksLib\tasks;

$HELP_MSG = <<<EOT
    >>>
    doFileTasksCmd module

    ToDo: option commands , example
    ToDo: make Task:execute implicit \$collectedTasks->extractTasksFromString('task:execute'); Where should task auto executet ?
    ToDo: \$tasks: ? type of input in swich 

    <<<
    EOT;

/*================================================================================
main (used from command line)
================================================================================*/

$optDefinition    = "t:c:f:o:h12345";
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

$collectedTasks = new tasks;

//$tasksLine = "task:task00" . PHP_EOL
//    . 'task:task01 /option1 /option2=xxx /option3="01teststring"' . PHP_EOL
//    . 'task:task02 /optionX /option2=Y /optionZ="Zteststring"' . PHP_EOL
//;
//$collectedTasks->extractTasksFromString($tasksLine);
//$collectedTasks->extractTasksFromString('task:execute');

//$tasksLine = "task:task00"
//    . 'task:task01 /option1 /option2=xxx /option3="01_Xteststring"'
//    . 'task:task02 /optionX /option2=Y /optionZ="02_Zteststring"'
//;
//$tasksLine = "task:clean4git";
//$tasksLine = "task:clean4release";

// build without properties: component path to rsgallery2_j4
// build without changes, increase id, prepare for release
// build type: component module plugin package
// build folder:
// build dev update version:
// Version ID  /increaseDevelop: x.x.x.n, release x.n.00, versionByConfig
//
//$tasksLine = "task:build /type=component";
//$tasksLine = "task:build /increaseId";
//$tasksLine = "task:build /increaseId /clean4release";

$tasksLine = '';

//$tasksLine .= ' task:buildExtension'
//    . ' /type=component'
//    . ' /srcRoot="./../../RSGallery2_J4"'
//    . ' /isNoRecursion=true'
//    . ' /buildDir="./../.packages"'
////    . ' /adminPath='
////    . ' /sitePath='
////    . ' /mediaPath='
//    . ' /name=rsgallery2'
//    . ' /extension=RSGallery2'
//// name.xml ?    . '/manifestFile='
////    . '/s='
////    . '/s='
////    . '/s='
//    . ' ';
//
//$collectedTasks->extractTasksFromString($tasksLine);
//$collectedTasks->extractTasksFromString('task:execute');

//$tasksLine .= ' task:forceVersionId'
//    . ' /id="9.9.9"'
//    . ' /srcRoot="./../../RSGallery2_J4/'
//    . ' /isNoRecursion=true'
//    . ' /type=component'
//    . ' /name=rsgallery2'
//;
//
//$tasksLine .= ' task:forceVersionId'
//    . ' /idFile="./VersionId.txt"'
//    . ' /srcRoot="./../../RSGallery2_J4/'
//    . ' /isNoRecursion=true'
//    . ' /type=component'
//    . ' /name=rsgallery2'
//;
//
//$tasksLine .= ' task:clean4release'
//    . ' /type=component'
//    . ' /name=rsgallery2'
//;
//
//$tasksLine .= ' task:clean4git'
//    . ' /type=component'
//    . ' /name=rsgallery2'
//    . ' /srcRoot="./../../RSGallery2_J4"'
//;
//
//
//--- RSG2 standard files ---------------------------------

$tasksLine .= "task:createFilenamesList" . ' /srcRoot="./../../RSGallery2_J4"' . ' /isNoRecursion=true' //    . ' /isCrawlSilent=false' default true ToDo:
    . ' /includeExt="php"'
//    . ' /includeExt="xmp"'
//    . ' /includeExt="xmp"'
//    . ' /includeExt="ini"'
//    . ' /includeFiles="???"'
//    . ' /excludeFiles="./../../RSGallery2_J4/.gitignore ./../../RSGallery2_J4/LICENSE.txt /../../RSGallery2_J4/README.md ./../../RSGallery2_J4/index.html "'
//   . ' /includeFolder="./Administrator'
//   . ' /includeFolder="./Administrator'
    . ' ';
$tasksLine .= "task:add2FilenamesList" . ' /srcRoot="./../../RSGallery2_J4/administrator"' //    . ' /isNoRecursion=true'
    . ' /includeExt="php"'
//    . ' /includeExt="xmp"'
//    . ' /includeExt="ini"'
//    . ' /includeExt="ts"'
//   . ' /includeFolder="./Administrator'
//   . ' /includeFolder="./Administrator'
    . ' ';
$tasksLine .= "task:add2FilenamesList" . ' /srcRoot="./../../RSGallery2_J4/components"' //    . ' /isNoRecursion=true'
    . ' /includeExt="php"'
//    . ' /includeExt="xmp"'
//    . ' /includeExt="ini"'
//    . ' /includeExt="ts"'
//   . ' /includeFolder="./Administrator'
//   . ' /includeFolder="./Administrator'
    . ' ';
$tasksLine .= "task:add2FilenamesList" . ' /srcRoot="./../../RSGallery2_J4/media"'
//    . ' /isNoRecursion=true'
//    . ' /includeExt="php"'
//    . ' /includeExt="xmp"'
//    . ' /includeExt="ini"'
    . ' /includeExt="ts"'
//   . ' /includeFolder="./Administrator'
//   . ' /includeFolder="./Administrator'
    . ' ';

//$tasksLine .= "task:printFilenamesList"
//    . ' ';

// $collectedTasks->extractTasksFromString($tasksLine);
// $collectedTasks->extractTasksFromString('task:execute');

////--- RSG2 module files ---------------------------------
//
//$tasksLine .= "task:createFilenamesList"
//    . ' /srcRoot="./../../RSGallery2_J4/module"'
//    . ' /isNoRecursion=true'
//;
//$collectedTasks->extractTasksFromString($tasksLine);
//$collectedTasks->extractTasksFromString('task:execute');
//
////--- RSG2 plugin files ---------------------------------
//
//$tasksLine .= "task:createFilenamesList"
//    . ' /srcRoot="./../../RSGallery2_J4/plugins"'
//    . ' /isNoRecursion=true'
//;
//$collectedTasks->extractTasksFromString($tasksLine);
//$collectedTasks->extractTasksFromString('task:execute');
//

//$tasksLine .= ' task:exchangeall_licenselines'
//    . ' /licenseText = "GNU General Public License version 2 or later"'
////    . ' /s='
//    . ' ';
//$collectedTasks->extractTasksFromString($tasksLine);
//$collectedTasks->extractTasksFromString('task:execute');
//

$tasksLine = ' task:clean4GitCheckin'
//    . ' /srcRoot="./../../RSGallery2_J4"'
//    . ' /isNoRecursion=true'
//    . ' /s='
    . ' ';
// $collectedTasks->extractTasksFromString($tasksLine);
// $collectedTasks->extractTasksFromString('task:execute');


//$tasksLine .= ' task:exchangeAll_licenseLines'
//    . ' /licenseText = "GNU General Public License version 2 or later"'
////    . ' /s='
//    . ' ';
//$collectedTasks->extractTasksFromString($tasksLine);
//$collectedTasks->extractTasksFromString('task:execute');
//
//$tasksLine .= ' task:exchangeAll_actCopyrightYearLines'
////    . ' /s='
//    . ' ';
//$collectedTasks->extractTasksFromString($tasksLine);
//$collectedTasks->extractTasksFromString('task:execute');
//
//$tasksLine .= ' task:exchangeAll_linkLines'
////    . ' /s='
//    . ' ';
//$collectedTasks->extractTasksFromString($tasksLine);
//$collectedTasks->extractTasksFromString('task:execute');
//
//$tasksLine .= ' task:exchangeAll_packages'
////    . ' /s='
//    . ' ';
//$collectedTasks->extractTasksFromString($tasksLine);
//$collectedTasks->extractTasksFromString('task:execute');
//
//$tasksLine .= ' task:exchangeAll_subPackageLines'
////    . ' /s='
//    . ' ';
//$collectedTasks->extractTasksFromString($tasksLine);
//$collectedTasks->extractTasksFromString('task:execute');

$tasksLine = ' task:updateAll_fileHeaders' . ' ';
$collectedTasks->extractTasksFromString($tasksLine);
$collectedTasks->extractTasksFromString('task:execute');

//$tasksLine .= "task: "
////    . ' /s='
//   . ' ';
//$collectedTasks->extractTasksFromString($tasksLine);
//$collectedTasks->extractTasksFromString('task:execute');
//$tasksLine .= "task: ";
////    . ' /s='
//   . ' ';
//$collectedTasks->extractTasksFromString($tasksLine);
//$collectedTasks->extractTasksFromString('task:execute');
//$tasksLine .= "task: ";
////    . ' /s='
//   . ' ';
//$collectedTasks->extractTasksFromString($tasksLine);
//$collectedTasks->extractTasksFromString('task:execute');
//$tasksLine .= "task: ";
////    . ' /s='
//   . ' ';
//$collectedTasks->extractTasksFromString($tasksLine);
//$collectedTasks->extractTasksFromString('task:execute');
//$tasksLine .= "task: ";
////    . ' /s='
//   . ' ';
//$collectedTasks->extractTasksFromString($tasksLine);
//$collectedTasks->extractTasksFromString('task:execute');
//$tasksLine .= "task: ";
////    . ' /s='
//   . ' ';
//$collectedTasks->extractTasksFromString($tasksLine);
//$collectedTasks->extractTasksFromString('task:execute');

$tasksLine = ' task:increaseVersionId' //    . ' /type=component'
    . ' /srcRoot="./../../RSGallery2_J4/"' //    . ' /isNoRecursion=true'
    . ' /name=rsgallery2' . ' /version=major|minor|patch|dev' . ' /s=' . ' ';
$collectedTasks->extractTasksFromString($tasksLine);
$collectedTasks->extractTasksFromString('task:execute');


$tasksLine = 'task:clearFilenamesList' . ' ';

$tasksLine .= ' task:buildExtension' . ' /type=component' . ' /srcRoot="./../../RSGallery2_J4"' //    . ' /isNoRecursion=true'
    . ' /buildDir="./../.packages"'
//    . ' /adminPath='
//    . ' /sitePath='
//    . ' /mediaPath='
    . ' /name=rsgallery2' . ' /extension=RSGallery2'
// name.xml ?    . '/manifestFile='
//    . '/s='
//    . '/s='
//    . '/s='
    . ' ';
$collectedTasks->extractTasksFromString($tasksLine);
$collectedTasks->extractTasksFromString('task:execute');


$tasksLine = '';
// $tasksLine = "task:createFileNamesList /callerProjectId=RSG2 /srcRoot='../../../LangMan4Dev' /includeExt='php' /isWriteListToFile=true /listFileName='../../testData/FoundFileNamesList.txt'";

//========================================================
// test external directories tasks

// clean $collectedTasks
$collectedTasks = new tasks;

$basePath = "..\\..\\LangMan4Dev";

//--- build_develop.tsk --------------------------------
//$tasksFile = "";
//$tasksFile="./tasksFile.cmd";
//$tasksFile="../../LangMan4DevProject/.buildPHP/build_develop.tsk";

//--- build_develop.tsk --------------------------------
//$tasksFile = "";
//$tasksFile="./tasksFile.cmd";
//$tasksFile="./tsk_file_examples/alignAll_use_Lines.tsk";
//$tasksFile="./tsk_file_examples/alignAll_use_Lines_JG.tsk";
//$tasksFile="./tsk_file_examples/exchangeAll_sinceInFiles_RSG2.tsk";

//$tasksFile="../../LangMan4DevProject/.buildPHP/updateAll_fileHeaders.tsk";

//$tasksFile="../../LangMan4DevProject/.buildPHP/build_develop.tsk";
//$tasksFile="../../LangMan4DevProject/.buildPHP/build_develop_plg_webservices.tsk";

//$tasksFile=".\\tsk_file_examples/fileNamesList.tsk";

//$tasksFile="../../JoomGallery_fith_dev/.cleanPHP/alignAll_use_Lines__web_site.tsk";
//$tasksFile="../../JoomGallery_fith_dev/.cleanPHP/alignAll_use_Lines__web_site.tsk";
//$tasksFile="../../JoomGallery_fith_dev/.cleanPHP/alignAll_use_Lines__web_admin.tsk";
//$tasksFile="../../JoomGallery_fith_dev/.buildPHP/build.tsk";

//$tasksFile="../../RSGallery2_J4_Dev/.buildPHP/build_mod_rsg2_gallery.tsk";
//$tasksFile="../../RSGallery2_J4_Dev/.buildPHP/build.tsk";
//$tasksFile="../../RSGallery2_J4_Dev/.buildPHP/build_step.tsk";
//$tasksFile="../../RSGallery2_J4_Dev/.buildPHP/build_plg_rsg2_gallery.tsk";
//$tasksFile="../../RSGallery2_J4_Dev/.buildPHP/build_plg_rsg2_webservice.tsk";
//$tasksFile="../../RSGallery2_J4_Dev/.cleanPHP/exchangeAll_actCopyrightYearLines.tsk";
//$tasksFile= "../../RSGallery2_J4_Dev/.buildPHP/build_package.tsk";

//$tasksFile= "../../plg_remoteMarkdown/.cleanPHP/updateAll_fileHeaders.tsk";

$tasksFile= "../../mod_jx_std_icons/.cleanPHP/updateAll_fileHeaders.tsk";

//$optionFile = '';
//$optionFile = 'xTestOptionFile.opt';
//$optionFiles [] = '.\options_version_tsk\build_develop.opt';
//$optionFiles [] = './options_version_tsk/build_step.opt';
//$optionFiles [] = '.\options_version_tsk\build_fix.opt';
//$optionFiles [] = '.\options_version_tsk\build_release.opt';
//$optionFiles [] = '.\options_version_tsk\build_major.opt

// tasks given by command line replace the debug settings above
if (isset($options['t']) || isset($options['f']) || isset($options['c']))
{
    $tasksLine      = '';
    $tasksFile      = '';
    $collectedTasks = new tasks();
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
            $tasksFile = $option;
            break;

        // separate list of task files
        case 'c':
            $collectedTasks->extractTasksFromFile($option);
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

$start = commandLineLib::print_header($options, $inArgs);

/*----------------------------------------------------------
   collect task
----------------------------------------------------------*/

//--- create class object ---------------------------------

$oDoFileTasks = new doFileTasks(); // $basePath, $tasksLine
$tasks        = new tasks();

//--- extract tasks from string or file ------------------

// Each source which is set adds its tasks

if (!empty ($tasksFile))
{
    print ("Tasks from file: " . $tasksFile . PHP_EOL);
    $tasks->extractTasksFromFile($tasksFile);
}

if ($collectedTasks->count() > 0)
{
    print ("Tasks collected: " . $collectedTasks->count() . PHP_EOL);
    $tasks->assignTasks($collectedTasks);
}

if (!empty ($tasksLine))
{
    print ("Tasks from line: " . $tasksLine . PHP_EOL);
    $tasks->extractTasksFromString($tasksLine);
}

// no source delivered a task
if ($tasks->count() == 0)
{
    print ("!!! Error: no task defined by task file (-f), collected files (-c) or task line (-t) !!!" . PHP_EOL);
    $hasError = 1;
}

//--- extract options from file(s) ------------------

if (!empty($optionFiles) && $tasks->count() > 0)
{
    print ("Loading option files: (" . count($optionFiles) . ')' . PHP_EOL);

    // options are added to the first task
    $task = $tasks->tasks[0];

    foreach ($optionFiles as $optionFile)
    {
        $task->extractOptionsFromFile($optionFile);
    }
}

print ($tasks->text());

/*----------------------------------------------------------
   assign tasks to DoFileTasks class
----------------------------------------------------------*/

// //--- extract tasks from string or file ---------------------------------

// if ($tasksFile != "") {
// $hasError = $oDoFileTasks->extractTasksFromFile($tasksFile);
// if (!empty ($hasError)) {
// print ("!!! Error on function extractTasksFromFile:" . $hasError
// . ' path: ' . $basePath . PHP_EOL);
// }

// } else {
// if ($collectedTasks->count() > 0) {
// $testTasks = $oDoFileTasks->assignTasks($collectedTasks);
// } else {
// $testTasks = $oDoFileTasks->extractTasksFromString($tasksLine);
// //if (!empty ($hasError)) {
// //    print ("!!! Error on function extractTasksFromString:" . $hasError
// //        . ' path: ' . $basePath . PHP_EOL);
// //}
// }
// }

// print ($oDoFileTasks->tasksText());

/*--------------------------------------------------
   execute tasks
--------------------------------------------------*/

if (empty ($hasError))
{

    //--- assign tasks ---------------------------------

    $oDoFileTasks->assignTasks($tasks);

    //--- execute tasks ---------------------------------

    // create task classes, when task execute is issued the task does execute
    $hasError = $oDoFileTasks->execute();

    if ($hasError)
    {
        print ("%%% doFileTaskCmd Error: " . $hasError . " on execute task: " . $oDoFileTasks->actTaskName . PHP_EOL);
    }

    if (!$hasError)
    {
        print ($oDoFileTasks->text() . PHP_EOL);
    }

}

commandLineLib::print_end($start);

print ("--- end  ---" . PHP_EOL);

