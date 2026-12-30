<?php

namespace Finnern\BuildExtension\src\fileManifestLib;

use Finnern\BuildExtension\src\codeByCaller\fileManifestLib\copyrightTextBase;
use Finnern\BuildExtension\src\semVersionLib\semVersionId;
use Finnern\BuildExtension\src\tasksLib\baseExecuteTasks;
use Finnern\BuildExtension\src\tasksLib\executeTasksInterface;
use Finnern\BuildExtension\src\tasksLib\option;
use Finnern\BuildExtension\src\tasksLib\task;

/*================================================================================
Class manifestFile
================================================================================*/

/*
 * manifest file interacts directly with the xml items
 * It reads and changes the manifest data inside the files
 * as required by options
 *
 * The manifest file is read by creation of class
 *
 * options are following the manifest xml format see below
   plugin example
    <extension type="plugin" group="webservices" method="upgrade">
	<name>plg_webservices_content</name>
	<author>Joomla! Project</author>
	<creationDate>2019-09</creationDate>
	<copyright>(C) 2019 Open Source Matters, Inc.</copyright>
	<license>GNU General Public License version 2 or later; see LICENSE.txt</license>
	<authorEmail>admin@joomla.org</authorEmail>
	<authorUrl>www.joomla.org</authorUrl>
	<version>4.0.0</version>
	<description>PLG_WEBSERVICES_CONTENT_XML_DESCRIPTION</description>
	<namespace path="src">Joomla\Plugin\WebServices\Content</namespace>
	<files>
		<folder plugin="content">services</folder>
		<folder>src</folder>
	</files>
	<languages>
		<language tag="en-GB">language/en-GB/plg_webservices_content.ini</language>
		<language tag="en-GB">language/en-GB/plg_webservices_content.sys.ini</language>
	</languages>
</extension>

<extension type="component" method="upgrade">
  <name>com_rsgallery2</name>
  <creationDate>2024.09.13</creationDate>
  <author>RSGallery2 Team</author>
  <authorEmail>team2@rsgallery2.org</authorEmail>
  <authorUrl>https://www.rsgallery2.org</authorUrl>
  <copyright>(c) 2005-2024 RSGallery2 Team</copyright>
  <license>GNU General Public License version 2 or later;</license>
  <version>5.0.12.5</version>
  <description>COM_RSGALLERY2_XML_DESCRIPTION</description>
  <element>RSGallery2</element>
  <namespace path="src">Rsgallery2\Component\Rsgallery2</namespace>
...
</extension>

 */

// ToDo: !!! read xml instead of lines !!!
// ToDo: include version class handling better into manifest
class manifestFile extends baseExecuteTasks implements executeTasksInterface
{
    // internal
    public string $manifestPathFileName = '';
    public manifestXml $manifestXml;

    public bool $isChanged = false;

    //--- manifest variables ---------------------------------------

    public string $extType {
        get => $this->retrieveXmlAttributeValue('extension', 'type', '');
        set => $this->assignXmlAttributeValue('extension', 'type', $value);
    }
    public string $extGroup {
        get => $this->retrieveXmlAttributeValue('extension', 'group', '');
        set => $this->assignXmlAttributeValue('extension', 'group', $value);
    }
    public string $extVersion {
        get => $this->retrieveXmlAttributeValue('extension', 'version', '');
        set => $this->assignXmlAttributeValue('extension', 'version', $value);
    }
    public string $extMethod {
        get => $this->retrieveXmlAttributeValue('extension', 'method', '');
        set => $this->assignXmlAttributeValue('extension', 'method', $value);
    }

    public string $componentName {
        get => $this->retrieveXmlValue('name', '');
        set => $this->assignXmlValue('name', $value);
    }

    public string $creationDate {
        get => $this->retrieveXmlValue('creationDate', '');
        set => $this->manifestXml->setByXml('creationDate', $value);
    }

    public string $authorEmail {
        get => $this->retrieveXmlValue('authorEmail', '');
        set => $this->assignXmlValue('authorEmail', $value);
    }

    public string $authorUrl {
        get => $this->retrieveXmlValue('authorUrl', '');
        set => $this->assignXmlValue('authorUrl', $value);
    }

    public string $copyright {
        get => $this->retrieveXmlValue('copyright', '');
        set => $this->assignXmlValue('copyright', $value);
    }

    public string $license {
        get => $this->retrieveXmlValue('$license', '');
        set => $this->assignXmlValue('$license', $value);
    }

    public string $version {
        get => $this->retrieveXmlValue('version', '');
        // set ($value) => { $this->assignXmlValue('version', $value) }
        set => $this->assignXmlValue('version', $value);
    }

    public string $description {
        get => $this->retrieveXmlValue('description', '');
        set => $this->assignXmlValue('description', $value);
    }

    // Name of extension for user like RSGallery2
    public string $element {
        get => $this->retrieveXmlValue('element', '');
        set => $this->assignXmlValue('element', $value);
    }

    public string $namespace {
        get => $this->retrieveXmlValue('namespace', '');
        set => $this->assignXmlValue('namespace', $value);
    }

    // </scriptfile>install_langman4dev.php</scriptfile>
    public string $scriptFile {
        get => $this->retrieveXmlValue('scriptFile', '');
        set => $this->assignXmlValue('scriptFile', $value);
    }


//--- files --------------------------------------

//--- folders ------------------------------------

// files ....


    //--- requests for assignment ---------------------------------

    public semVersionId $versionId;
    //private copyrightText $copyright; //  use copyrightBaseText

    // requests [name]= value
    public bool $isUpdateCreationDate = false;

    //--- manifest flags ---------------------------------------

    // copyright-, version-classes have their own
    public bool $isUpdateActCopyrightYear = false;
    // ToDo: use version and flags
    // public bool $isIncrementVersion_build = false;
    // use actual year
    private array $requests = [];

    /*====================================================
    class constructor
    ====================================================*/

    public function __construct($srcRoot = "", $manifestPathFileName = '')
    {
        try
        {
            parent::__construct($srcRoot, false);

            $this->manifestXml          = new manifestXml();
            $this->manifestPathFileName = $manifestPathFileName;

//            if (is_file($manifestPathFileName)) {
//
//                // does read xml immediately
//                $this->readFile($manifestPathFileName);
//            } else {
//                // ToDo: error message or create file ?
//                $this->manifestXml = new manifestXml($manifestPathFileName);
//            }

            $this->versionId = new semVersionId();
            //$this->copyright = new copyrightText();

        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
        }
        // print('exit __construct: ' . $hasError . PHP_EOL);
    }


//    private static function manifestPathFileName($srcRoot, $baseComponentName): string
//    {
//        // $manifestPathFileName = '';
//
//        $manifestPathFileName = $srcRoot . '/' . $baseComponentName . '.xml';
//
//        return $manifestPathFileName;
//    }

//    // Task name with options
//    public function assignTask(task $task): int
//    {
//        $this->taskName = $task->name;
//
//        $options = $task->options;
//
//        foreach ($options->options as $option) {
//
//            $isBaseOption = $this->assignBaseOption($option);
//
//            // version: ToDo: create on construct and use flags on execute
//
//            // base options are already handled
//            if (!$isBaseOption) {
//                $isVersionOption = $this->semVersionId->assignVersionOption($option);
//            }
//
//            if (!$isBaseOption && !$isVersionOption) {
//
//                $this->assignManifestOption($option);
//                // $OutTxt .= $task->text() . PHP_EOL;
//            }
//        }
//
//        return 0;
//    }

    /**
     *
     * @param   mixed  $option
     * @param   task   $task
     *
     * @return bool
     */
    public function assignOption(option $option): bool
    {
        // ToDo: on each option assign isForce... , then use it on write
        // Actual assigned options are only used if the value is not set in the manifest file

        $isOptionConsumed = parent::assignOption($option);

        if (!$isOptionConsumed)
        {

            $isOptionConsumed = $this->versionId->assignVersionOption($option);
        }

        if (!$isOptionConsumed)
        {

            if (str_starts_with($option->name, 'mani:'))
            {

                $name = strtolower(substr($option->name, 5));
                switch (strtolower($name))
                {
                    // manifestFile
                    case strtolower('manifestFile'):
                        print ('     option ' . $name . ': "' . $option->value . '"' . PHP_EOL);
                        $this->manifestPathFileName = $option->value;
                        $isOptionConsumed           = true;
                        break;

                    //--- xml elements values to be written --------------------------------------

                    // COM_LANG4DEV, plg_webservices_content
                    case strtolower('componentName'):
                        // component / module / plugin
                    case strtolower('extensionType'):
                    case strtolower('extensionGroup'):
                    case strtolower('extensionVersion'):
                    case strtolower('extensionMethod'):

                        // component name like com_rsgallery2
                    case strtolower('name'):
                    case strtolower('author'):
                    case strtolower('creationDate'):
                    case strtolower('copyright'):
                    case strtolower('license'):
                    case strtolower('authorEmail'):
                    case strtolower('authorUrl'):
                    case strtolower('version'):
                    case strtolower('description'):
                        // element: name like RSGallery2,
                    case strtolower('element'):
                    case strtolower('namespace'):
                    case strtolower('type'):

                    case strtolower('sinceYear'):
                    case strtolower('actYear'):

                        print ('     option ' . $name . ': "' . $option->value . '"' . PHP_EOL);
                        $this->requests[$name] = $option->value;
                        $isOptionConsumed      = true;
                        break;

                    //--- flags to execute --------------------------------------

                    case strtolower('isUpdateCreationDate'):
                        print ('     option ' . $name . ': "' . $option->value . '"' . PHP_EOL);
                        $this->isUpdateCreationDate = $option->toBool();
                        $isOptionConsumed           = true;
                        break;

                    // done automatically below with flags for semVersionId
//                case strtolower('isIncrementVersion_build'):
//                    print ('     option ' . $name . ': "' . $option->value . '"' . PHP_EOL);
//                    $this->isIncrementVersion_build = $option->value;
//                    $isOptionConsumed = true;
//                    break;

                    case strtolower('isUpdateActCopyrightYear'):
                        print ('     option ' . $name . ': "' . $option->value . '"' . PHP_EOL);
                        $this->isUpdateActCopyrightYear = $option->toBool();
                        $isOptionConsumed               = true;
                        break;

                } // switch
            }
        }

        return $isOptionConsumed;
    }

    public function execute(): int // $hasError
    {
        print('---------------------------------------------------------' . PHP_EOL);
        print("Execute manifestFile: " . PHP_EOL);
        print('---------------------------------------------------------' . PHP_EOL);

        $hasError = 0;

        // does read xml immediately
        $this->readFile($this->manifestPathFileName);

        // Manifest file must be loaded
        if (!empty ($this->manifestXml))
        {

            //--- version line -----------------------------------

            $this->isChanged |= $this->increaseVersion();

            //---  -----------------------------------

            if ($this->isUpdateCreationDate)
            {
                $this->isChanged |= $this->updateCreationDate();
            }

            //---  -----------------------------------

            if ($this->isUpdateActCopyrightYear)
            {
                $this->isChanged |= $this->updateActCopyrightYear();
            }


            //--- xml variable assign requests -----------------------------------

            $this->isChanged |= $this->requestVariables();

            //--- save on change -----------------------------------

            $this->saveOnChange();

        }

        return $hasError;
    }

    /**
     * @param   mixed  $manifestPathFileName
     *
     * @return void
     * @throws \Exception
     */
    public function readFile(mixed $manifestPathFileName): bool
    {
        // $this->manifestXml = new manifestXml($manifestPathFileName);
        $this->manifestXml->readManifestXml($manifestPathFileName);

        return $this->manifestXml->isXmlLoaded;
    }

    private function increaseVersion(): bool
    {
        $isChanged = false;

        try
        {
            $manifestXml = $this->manifestXml;

            //--- old version ID -----------------------------------

            $inVersionId = (string) $manifestXml->getByXml('version', '');

            // $this->semVersionId = new semVersionId($inCopyright);

            //--- update  -----------------------------------

            // $this->versionId->inVersionId =  $inVersionId;
            $this->versionId->assignInId($inVersionId);

            // exchange for new version id
            $this->versionId->update();

            //--- version line -----------------------------------

            $outVersionId = $this->versionId->outVersionId;

            if ($outVersionId != $inVersionId)
            {

                // $manifestXml->semVersionId->outVersionId = $outVersionId;
                // $manifestXml->setByXml('version', $outVersionId);
                $this->version = $outVersionId;

                $isChanged = true;
            }

        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
            $hasError = -101;
        }

        return $isChanged;
    }

    public function updateCreationDate(): bool
    {
        $isChanged = false;

        try
        {
            $manifestXml = $this->manifestXml;

            //--- actual date -----------------------------

            // $date = "2024.08.24";
            $date_format = 'Y.m.d';
            $actDate     = date($date_format);

            //--- manifest creation date -----------------------------------

            $oldDate = $this->creationDate;

            if ($oldDate != $actDate)
            {

                $this->creationDate = $actDate;

                $isChanged = true;
            }

        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
            $hasError = -101;
        }

        return $isChanged;
    }

    private function updateActCopyrightYear(): bool
    {
        $isChanged = false;

        try
        {

            $manifestXml = $this->manifestXml;

            $date_format = 'Y';
            $actYear     = date($date_format);

            $isChanged = $this->assignActCopyrightYear($actYear);

        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
            $hasError = -101;
        }

        return $isChanged;
    }

    private function assignActCopyrightYear(string $actYear): bool
    {
        $isChanged = false;

        try
        {

            $manifestXml = $this->manifestXml;

            //--- old version ID -----------------------------------

            $inCopyright = (string) $manifestXml->getByXml('copyright', '');

            //--- update  -----------------------------------

            $copyrightText = new copyrightTextBase($inCopyright);

            if ($copyrightText->actCopyrightDate != $actYear)
            {

                $copyrightText->actCopyrightDate = $actYear;
                $outCopyrightText                = $copyrightText->formatCopyrightManifest();

                // $this->manifestXml->setByXml('copyright', $outCopyrightText);
                $this->copyright = $outCopyrightText;
                $isChanged       = true;
            }

        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
            $hasError = -101;
        }

        return $isChanged;
    }

    private function requestVariables(): bool
    {
        $isChanged = false;

        try
        {

            $manifestXml = $this->manifestXml;

            foreach ($this->requests as $requestName => $requestValue)
            {
                switch (strtolower($requestName))
                {

                    case strtolower('componentName'):
                        // component / module / plugin

                        // component name like com_rsgallery2
                    case strtolower('name'):
                    case strtolower('author'):
                    case strtolower('creationDate'):
                    case strtolower('copyright'):
                    case strtolower('license'):
                    case strtolower('authorEmail'):
                    case strtolower('authorUrl'):
                    case strtolower('version'):
                    case strtolower('description'):
                        // element: name like RSGallery2,
                    case strtolower('element'):
                    case strtolower('namespace'):
                    case strtolower('type'):
                        // direct assignment to XML element
                        print ('     request: ' . $requestName . ' ' . $requestValue . PHP_EOL);
                        $this->manifestXml->setByXml($requestName, $requestValue);

                        $isChanged = true;
                        break;

                    case strtolower('extensionType'):
                    case strtolower('extensionGroup'):
                    case strtolower('extensionVersion'):
                    case strtolower('extensionMethod'):

                        $elementName          = 'extension';
                        $elementAttributeName = substr($requestName, 9);

                        // direct assignment to XML attribute
                        print ('     request: ' . $requestName . ' ' . $requestValue . PHP_EOL);
                        $this->manifestXml->setAttributeByXml($elementName, $elementAttributeName, $requestValue);
                        $isChanged = true;
                        break;

                    case strtolower('actYear'):
                        print ('     request: ' . $requestName . ' ' . $requestValue . PHP_EOL);
                        $isChanged = $this->assignActCopyrightYear($requestValue);
                        break;

                    case strtolower('sinceYear'):
                        print ('     request: ' . $requestName . ' ' . $requestValue . PHP_EOL);
                        $isChanged = $this->assignSinceCopyrightYear($requestValue);
                        break;

                }
            }

        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
            $hasError = -101;
        }

        return $isChanged;
    }

    private function assignSinceCopyrightYear(string $actYear): bool
    {
        $isChanged = false;

        try
        {

            $manifestXml = $this->manifestXml;

            //--- old version ID -----------------------------------

            $inCopyright = (string) $manifestXml->getByXml('copyright', '');

            //--- update  -----------------------------------

            $copyrightText = new copyrightTextBase($inCopyright);

            if ($copyrightText->sinceCopyrightDate != $actYear)
            {

                $copyrightText->sinceCopyrightDate = $actYear;
                $outCopyrightText                  = $copyrightText->formatCopyrightManifest();

                // $this->manifestXml->setByXml('copyright', $outCopyrightText);
                $this->copyright = $outCopyrightText;
                $isChanged       = true;
            }

        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
            $hasError = -101;
        }

        return $isChanged;
    }



//    public function readFile(string $filePathName=''): bool
//    {
//        $isRead = false;
//
//        try {
//
//            if ($filePathName != '') {
//                // save in class
//                $this->manifestPathFileName = $filePathName;
//            }
//
//            $$manifestPathFileName = $this->manifestPathFileName;
//
//            // ToDo: on xml over more lines -> better read xml objects
//
//            if (is_file($$manifestPathFileName)) {
//                $inLines = file($$manifestPathFileName);
//
//                $headerLines = [];
//                $otherLines  = [];
//
//                $isHeaderLine = true;
//                $isScriptFound = false;
//
//                foreach ($inLines as $line) {
//                    if ($isHeaderLine) {
//
//                        //--- header lines -------------------------------
//
//                        $isHeaderLine = $this->assignHeaderLine($line);
//                        if ($isHeaderLine) {
//                            $headerLines[] = $line;
//                        } else {
//                            // End of header lines
//                            $otherLines[] = $line;
//                        }
//                    } else {
//
//                        //--- later lines -------------------------------
//
//                        // assign install script
//                        if (! $isScriptFound) {
//
//                            $isScriptFound = $this->checkforScriptfile($line);
//                        }
//
//                        $otherLines[] = $line;
//                    }
//                }
//
//                $this->headerLines = $headerLines;
//                $this->otherLines  = $otherLines;
//
//                $isRead = true;
//            }
////            else {
////
////            }
//
//        } catch (\Exception $e) {
//            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
//            $hasError = -101;
//        }
//
//        return $isRead;
//    }
//
//    public function writeFile(string $filePathName=''): int
//    {
//        $isSaved = false;
//
//        try {
//
//            if ($filePathName != '') {
//                // save in class
//                $this->manifestPathFileName = $filePathName;
//            }
//            $$manifestPathFileName = $this->manifestPathFileName;
//
//            // build header from variables
//            $this->createHeaderLines();
//
//            $this->outLines = array_merge ($this->headerLines, $this->otherLines);
//
//            file_put_contents($$manifestPathFileName, $this->outLines);
//            $isSaved = True;
//
//        } catch (\Exception $e) {
//            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
//            $hasError = -101;
//        }
//
//        return $isSaved;
//    }

//    public function extractVersionId (){
//
//
//    }
//
//    public function exchangeVersionId (){
//
//
//    }
//

    /**
     * @return void
     */
    public function saveOnChange(): void
    {
        if ($this->isChanged)
        {
            $this->writeFile();
        }
    }

//    private function itemName(string $line) {
//
//        $name = '';
//
//        // is xml element
//        $idxStart = strpos($line, '<');
//
//        if ($idxStart !== false) {
//            // xml flag
//            // <?xml version="1.0" encoding="utf-8" ? >
//            if (str_contains($line, '<?xml')) {
//                $name = '?xml';
//            } else {
//
//                // standard form <element>value</element> contains '</'
//                // <name>com_rsgallery2</name>
//                $idxStandard = strpos($line, '</');
//                if ($idxStandard !== false) {
//
//                    $idxEnd = strpos($line, '>', $idxStart+1);
//                    if ($idxEnd !== false) {
//                        $name = substr($line, $idxStart + 1, $idxEnd - $idxStart-1);
//                    }
//
//                    // <namespace path="src">Rsgallery2\Component\Rsgallery2</namespace>
//                    // if blank in name use first part
//                    $idxSpace = strpos($name, ' ');
//                    if ($idxSpace !== false) {
//                        $name = substr($name, 0,$idxSpace);
//                    }
//
//                } else {
//                    // <extension type="component" method="upgrade">
//                    // if blank in name use first part
//                    $idxSpace = strpos($line, ' ',$idxStart+1);
//                    if ($idxSpace !== false) {
//                        // $name = substr($name, 0,$idxSpace - 1);
//                        $name = substr($line, $idxStart + 1, $idxSpace - 1);
//                    }
//                }
//            }
//        }
//
//        return $name;
//    }
//
//
//    private function extractContent(string $line) : string
//    {
//        $value = '';
//
//        // <element>value</element> contains -> standard form
//
//        $idxStart = strpos($line, '>');
//
//        if ($idxStart !== false) {
//
//            $idxEnd = strpos($line, '<', $idxStart + 1);
//            if ($idxEnd !== false) {
//
//                $value = substr($line, $idxStart +1, $idxEnd - $idxStart -1);
//            }
//
////                // if blank in value use first part
////                $idxSpace =strpos($value, ' ');
////                if ($idxSpace !== false) {
////
////                    $value = substr($value, $idxSpace-1);
////
////                }
//        }
//
//        return $value;
//    }
//
//    private function extractExtension(string $inLine) {
//
//        $type = '???';
//        $group = '';
//        $version = '';
//        $method = '???';
//
//        // <extension type="component" method="upgrade">
//        $line = trim($inLine);
//
//        if (str_starts_with($line, '<extension')) {
//
//            // ToDo: on multiple lines ???
//            // In one line ?
//            if (str_contains($line, '>')) {
//
//                //--- type ----------------------------------
//
//                $idxType= strpos($line, 'type=');
//                if ($idxType !== false) {
//                    $idxStart = strpos($line, '"', $idxType + 4);
//
//                    if ($idxStart !== false) {
//                        $idxEnd = strpos($line, '"', $idxStart+1);
//                        if ($idxEnd !== false) {
//                            $type = substr($line, $idxStart + 1, $idxEnd - $idxStart - 1);
//                        }
//                    }
//                }
//
//                //--- group ----------------------------------
//
//                $idxGroup= strpos($line, 'group=');
//                if ($idxGroup !== false) {
//                    $idxStart = strpos($line, '"', $idxGroup + 5);
//
//                    if ($idxStart !== false) {
//                        $idxEnd = strpos($line, '"', $idxStart+1);
//                        if ($idxEnd !== false) {
//                            $group = substr($line, $idxStart + 1, $idxEnd - $idxStart - 1);
//                        }
//                    }
//                }
//
//                //--- version ----------------------------------
//
//                $idxVersion= strpos($line, 'version=');
//                if ($idxVersion !== false) {
//                    $idxStart = strpos($line, '"', $idxVersion + 7);
//
//                    if ($idxStart !== false) {
//                        $idxEnd = strpos($line, '"', $idxStart+1);
//                        if ($idxEnd !== false) {
//                            $version = substr($line, $idxStart + 1, $idxEnd - $idxStart - 1);
//                        }
//                    }
//                }
//
//                //--- method ----------------------------------
//
//                $idxMethod= strpos($line, 'method=');
//                if ($idxMethod !== false) {
//
//                    $idxStart = strpos($line, '"', $idxMethod +7);
//
//                    if ($idxStart !== false) {
//                        $idxEnd = strpos($line, '"', $idxStart + 1);
//                        if ($idxEnd !== false) {
//                            $method = substr($line, $idxStart + 1, $idxEnd - $idxStart - 1);
//                        }
//                    }
//                }
//
//            }
////            else {
////                // read part if exists or in next lines ...
////                // section starts
////            }
//        }
//
//        return [$type, $group, $version, $method];
//    }
//
//    private function createHeaderLineExtension(): string {
//
//        // <extension type="component" method="upgrade">
//        // "    <name>com_rsgallery2</name>"
//        $line = '<';
//        $line .= 'extension type="' . $this->extType;
//
//        if ( ! empty($this->extGroup)){
//            $line .= '" group="' . $this->extGroup;
//        }
//
//        if ( ! empty($this->extVersion)){
//            $line .= '" version="' . $this->extVersion;
//        }
//
//        $line .= '" method="' . $this->extMethod;
//        $line .= '">';
//
//        return $line;
//    }
//
//    private function checkforScriptfile(mixed $line) : bool
//    {
//        $isScriptLine = false;
//
//        try {
//            $itemName = $this->itemName($line);
//
//            if ($itemName == 'scriptfile') {
//
//                $isScriptLine = true;
//
//                $this->scriptFile =  $this->extractContent($line);
//            }
//        } catch (\Exception $e) {
//            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
//            $hasError = -101;
//        }
//
//        return $isScriptLine;
//    }

    /**
     * @return void
     */
    public function writeFile(): bool
    {
        $isSaved = $this->manifestXml->writeManifestXml();

        return $isSaved;
    }

    public function executeFile(string $filePathName): int
    {
        // TODO: Implement executeFile() method.
        return 0;
    }

    public function text(): string
    {
        $OutTxt = "------------------------------------------" . PHP_EOL;
        $OutTxt .= "--- semVersionId ---" . PHP_EOL;


        $OutTxt .= "Not defined yet " . PHP_EOL;

        /**
         * $OutTxt .= "fileName: " . $this->fileName . PHP_EOL;
         * $OutTxt .= "fileExtension: " . $this->fileExtension . PHP_EOL;
         * $OutTxt .= "fileBaseName: " . $this->fileBaseName . PHP_EOL;
         * $OutTxt .= "filePath: " . $this->filePath . PHP_EOL;
         * $OutTxt .= "srcPathFileName: " . $this->srcPathFileName . PHP_EOL;
         * /**/

        return $OutTxt;
    }

    private function assignXmlValue(string $name, string $value): string
    {
        $actValue = $this->manifestXml->getByXml($name, '');

        if ($actValue == '')
        {
            print ("!!! Error: Can't update ' . $name . ': It does not exist in manifest file" . PHP_EOL);
        }
        else
        {


            if ($actValue != $value)
            {
                $this->manifestXml->setByXml($name, $value);

                $this->isChanged = true;
            }
        }

        return $value;
    }

    private function assignXmlAttributeValue(string $elementName, string $elementAttributeName, $value)
    {
        $actValue = $this->manifestXml->getByXml($elementName, $elementAttributeName);

        if ($actValue != $value)
        {
            $this->manifestXml->setAttributeByXml($elementName, $elementAttributeName, $value);

            $this->isChanged = true;
        }

        return $value;
    }

    private function retrieveXmlValue(string $name, string $default): string
    {
        $foundValue = $this->manifestXml->getByXml($name, $default);

        $resultValue = $default;

        if (!empty ($foundValue))
        {
            $resultValue = (string) $foundValue;
        }

        return $resultValue;
    }

    private function retrieveXmlAttributeValue(string $elementName, string $elementAttributeName, string $default)
    {
        $foundValue = $this->manifestXml->getAttributeByXml($elementName, $elementAttributeName, $default);

        $resultValue = $default;

        if (!empty ($foundValue))
        {
            $resultValue = (string) $foundValue;
        }

        return $resultValue;
    }

}
