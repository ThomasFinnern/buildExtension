<?php

namespace Finnern\BuildExtension\src;

require_once 'autoload/autoload.php';

use Finnern\tasksLib\src\tasksLib\commandLineLib;
use Finnern\tasksLib\src\tasksLib\task;

$HELP_MSG = <<<EOT
    >>>
    class buildExtension

    ToDo: option commands , example

    <<<
    EOT;

/*================================================================================
main (used from command line)
================================================================================*/

$optDefinition    = "t:f:o:a:h12345";
$isPrintArguments = false;
#$isPrintArguments = true;

[$inArgs, $options] = commandLineLib::argsAndOptions($argv, $optDefinition, $isPrintArguments);

$LeaveOut_01 = true;
$LeaveOut_02 = true;
$LeaveOut_03 = true;
$LeaveOut_04 = true;
$LeaveOut_05 = true;

/*--------------------------------------------
variables
--------------------------------------------*/

$tasksLine = ' task:buildExtension' . ' /type=component' . ' /srcRoot="./../../RSGallery2_J4"' //    . ' /isNoRecursion=true'
    . ' /buildDir="./../.packages"'
//    . ' /adminPath='
//    . ' /sitePath='
//    . ' /mediaPath='
    . ' /name=com_rsgallery2' . ' /extension=RSGallery2'
//    . ' /version=5.0.12.4'
//    . ' /isForceVersion=false'
//    . ' /isIncrementVersion_major = true'
//    . ' /isIncrementVersion_minor = true'
//    . ' /isIncrementVersion_revision = true'
//    build release is like fix ? and clean up things
//    . ' /isBuildRelease = true'
//    . ' /isBuildRelease = false'
//    each creation of package will increase the build number
//    . ' /isIncrementVersion_build = false'
    . ' /isIncrementVersion_build = true'
//    fix will increase revision and reset build counter
//    . ' /isBuildFix = true'
//    release will increase minor and reset revision and build counter
//    . ' /isBuildRelease = true'
//    . ' /isBuildFix = true'

// name.xml ?    . '/manifestFile='
//    . '/s='
//    . '/s='
//    . '/s='
;
$tasksLine = "";

// ToDo: option release date option release file date

//$basePath = "..\\..\\RSGallery2_J4";
//$basePath = "../../LangMan4DevProject";

//$taskFile="./build_fix.tsk";
//$taskFile="./build_Develop.tsk";
//$taskFile="./build_release.tsk";
//$taskFile='./build_tsk/build_test.tsk';

//$taskFile = '../../LangMan4DevProject/.buildPHP/build_fix.tsk';
//$taskFile = '../../LangMan4DevProject/.buildPHP/build_step.tsk';
//$taskFile = '../../LangMan4DevProject/.buildPHP/build_develop.tsk';
//$taskFile = '../../LangMan4DevProject/.buildPHP/build_plugin_webservices.tsk';
//$taskFile = '../../LangMan4DevProject/.buildPHP/build.tsk';

//$taskFile = '../../testjapi/.buildPHP/build_step.tsk';

//$taskFile = '../../mod_jx_std_icons/.buildPHP/build.tsk';
//$taskFile = '../../mod_jx_std_icons\.buildPHP\build.tsk';

//$taskFile = '../../JoomGallery_fith_dev/.buildPHP/build.tsk';
//$taskFile = '../../JoomGallery_fith_dev/.buildPHP/build_raw.tsk';
//$taskFile = '../../JoomGallery_fith_dev/.buildPHP/build_raw.tsk';
//$taskFile = '../../JoomGallery_fith_dev/.buildPHP/build_api01.tsk';

//$taskFile = '../../RSGallery2_J4_Dev/.buildPHP_extern/build_plugin_rsg2_console.tsk';
$taskFile = '../../RSGallery2_J4_Dev/.buildPHP/build_plg_rsg2_console.tsk';
//$taskFile = '../../RSGallery2_J4_Dev/.buildPHP/build_mod_rsg2_gallery.tsk';
//$taskFile = '../../RSGallery2_J4_Dev/.buildPHP/build_mod_rsg2_slideshow.tsk';
//$taskFile = '../../RSGallery2_J4_Dev/.buildPHP/build_package.tsk';
//$taskFile = '../../RSGallery2_J4_Dev/.buildPHP/build_plg_rsg2_console.tsk';
//$taskFile = '../../RSGallery2_J4_Dev/.buildPHP/build_plg_rsg2_gallery.tsk';
//$taskFile = '../../RSGallery2_J4_Dev/.buildPHP/build_plg_rsg2_webservice.tsk';

//$taskFile = '../../plg_remoteMarkdown/.buildPHP/build.tsk';

//$optionFile = '';
//$optionFile = 'xTestOptionFile.opt';
//$optionFiles [] = '.\options_version_tsk\build_develop.opt';
//$optionFiles [] = './options_version_tsk/build_step.opt';
//$optionFiles [] = '.\options_version_tsk\build_fix.opt';
//$optionFiles [] = '.\options_version_tsk\build_release.opt';
//$optionFiles [] = '.\options_version_tsk\build_major.opt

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

// for start / end diff
$start = commandLineLib::print_header($options, $inArgs);

/*----------------------------------------------------------
   collect task
----------------------------------------------------------*/

//--- create class object ---------------------------------

$task = new task();

//--- extract tasks from string or file ------------------

if (!empty ($taskFile))
{
    $task = $task->extractTaskFromFile($taskFile);
}
else
{
    $task = $task->extractTaskFromString($tasksLine);
}

//--- extract options from file(s) ------------------

if (!empty($optionFiles))
{
    foreach ($optionFiles as $optionFile)
    {
        $task->extractOptionsFromFile($optionFile);
    }
}

print ($task->text());

/*--------------------------------------------------
   execute task
--------------------------------------------------*/

if (empty ($hasError))
{

    $oBuildExtension = new buildExtension();

    //--- assign tasks ---------------------------------

    $hasError = $oBuildExtension->assignTask($task);
    if ($hasError)
    {
        print ("!!! Error on function assignTask:" . $hasError) . PHP_EOL;
    }
    else
    {
        print ($oBuildExtension->text() . PHP_EOL);
    }

    //--- execute tasks ---------------------------------

    if (!$hasError)
    {
        $hasError = $oBuildExtension->execute();
        if ($hasError)
        {
            print ("!!! Error on function execute:" . $hasError) . PHP_EOL;
        }
    }

//	print ($oBuildExtension->text() . PHP_EOL);
    print (PHP_EOL . '----------------------------' . PHP_EOL);
    print ('... Zipping finished .......' . PHP_EOL);

}

commandLineLib::print_end($start);

print ("--- end  ---" . PHP_EOL);

