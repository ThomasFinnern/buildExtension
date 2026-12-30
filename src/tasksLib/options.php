<?php

namespace Finnern\BuildExtension\src\tasksLib;

// use DateTime;


/*================================================================================
Class options
================================================================================*/

class options
{

    /**
     * @var option[] $options
     */
    public $options;

    /*--------------------------------------------------------------------
    construction
    --------------------------------------------------------------------*/

    public function __construct($options = [])
    {
        $hasError = 0;
        try
        {
//            print('*********************************************************' . PHP_EOL);
//            print ("count options: " . count ($options) . PHP_EOL);
//            print('---------------------------------------------------------' . PHP_EOL);

            $this->options = $options;
        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
            $hasError = -101;
        }
//        // print('exit __construct: ' . $hasError . PHP_EOL);
    }

    public function clear(): void
    {
        $this->options = [];
    }

    public function count(): int
    {
        return (count($this->options));
    }

    public function getOptionValue(string $name = '', bool $isIgnoreCase = false): string
    {
        $value   = '';
        $isFound = false;

        foreach ($this->options as $option)
        {
            if ($isIgnoreCase)
            {
                $isFound = strtolower($option->name) === strtolower($name);
            }
            else
            {
                $isFound = $option->name === $name;
            }

            if ($isFound)
            {
                $value = $option->value;
                break;
            }
        }

        return ($value);
    }

    public function getOption(string $name = '', bool $isIgnoreCase = false): option
    {
        $foundOption = null;
        $isFound     = false;

        foreach ($this->options as $option)
        {
            if ($isIgnoreCase)
            {
                $isFound = strtolower($option->name) === strtolower($name);
            }
            else
            {
                $isFound = $option->name === $name;
            }

            if ($isFound)
            {
                $foundOption = $option;
                break;
            }
        }

        return ($foundOption);
    }

    public function delOption(string $name = '', bool $isIgnoreCase = false): string
    {
        $isFound = false;

        foreach ($this->options as $idx => $option)
        {
            if ($isIgnoreCase)
            {
                $isFound = strtolower($option->name) === strtolower($name);
            }
            else
            {
                $isFound = $option->name === $name;
            }

            // delete found
            if ($isFound)
            {
                unset($this->options[$idx]);

                break;
            }
        }

        return ($isFound);
    }

    /**
     * Extract options from lines of file
     * See *.tsk (*.opt) for examples
     *
     * @param   string  $optionsFile
     *
     * @return $this
     */
    public function extractOptionsFromFile(string $optionsFile): options
    {
        // print('*********************************************************' . PHP_EOL);
        print ("extractOptionsFromFile: " . $optionsFile . PHP_EOL);
        print('---------------------------------------------------------' . PHP_EOL);

        try
        {
            if (!is_file($optionsFile))
            {
                // not working $realPath = realpath($taskFile);
                throw new \Exception('Options file not found: "' . $optionsFile . '"');
            }

            $content = file_get_contents($optionsFile); //Get the file
            $lines   = explode("\n", $content); //Split the file by each line

            $this->extractOptionsFromLines($lines);

        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
            $hasError = -101;
        }

        return $this;
    }

    /**
     * @param   array  $lines
     *
     * @return void
     */
    public function extractOptionsFromLines(array $lines): void
    {
        foreach ($lines as $line)
        {

            //--- comments and trim -------------------------------------------

            $line = trim($line);
            if (empty($line))
            {
                continue;
            }

            // ignore comments
            if (str_starts_with($line, '//'))
            {
                continue;
            }

            // ToDo: use before each ? "/*" comments like lang manager

            //--- useful line -------------------------------------------

            $this->extractOptionsFromString($line);
        }

    }

    public function extractOptionsFromString($inOptionsString = ""): options
    {
        // 2025.03.11 $this->clear();

        try
        {
            $optionsString = Trim($inOptionsString);

            // multiple: /optionName or /optionName=value or /optionName="optionValue"
            while ($this->isOptionString($optionsString))
            {
                // --- scan end of option -------------------------------

                // first find '=' then check for '"' .
                $idxEqual = strpos($optionsString, "=");
                $idxSpace = strpos($optionsString, " ");

                // '=' behind a space belongs to a later option: this one is a flag without value
                if ($idxSpace !== false && $idxEqual > $idxSpace)
                {
                    $idxEqual = false;
                }

                # '=' value found ?
                if ($idxEqual)
                {
                    // string doesn't stop after '='
                    if (strlen($optionsString) > $idxEqual + 1)
                    {
                        $quotation = $optionsString[$idxEqual + 1];


                        // check for '"'
                        if (in_array($quotation, array('"', '\'')))
                        {
                            $idxEnd = strpos($optionsString, $quotation, $idxEqual + 2);
                        }
                        else
                        {
                            $idxEnd = strpos($optionsString, " ");
                        }
                    }
                    else
                    {
                        $idxEnd = strpos($optionsString, " ");
                    }
                }
                else
                {
                    $idxEnd = strpos($optionsString, " ");
                }

                # --- extract first option from string -------------------------------

                // last option in string
                if ($idxEnd === false)
                {
                    // this option string part
                    $singleOption = $optionsString;

                    // No more option parts
                    $optionsString = '';
                }
                else
                {
                    // this option string part
                    $singleOption = substr($optionsString, 0, $idxEnd + 1);

                    // further options string part
                    $optionsString = substr($optionsString, $idxEnd + 1);
                    $optionsString = Trim($optionsString);
                }

                // extract actual option
                $option = (new option())->extractOptionFromString($singleOption);
                $this->addOption($option);
            }
        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
            $hasError = -101;
        }

        return $this;
    }

    /*--------------------------------------------------------------------
    extractOptionsFromString
    --------------------------------------------------------------------*/

    /**
     * Check if string starts with '-'or '/'
     *
     * @param   string  $inOptionsString
     *
     * @return bool
     */
    private function isOptionString(string $inOptionsString)
    {
        $isOptionString = false;

        $optionsString = Trim($inOptionsString);

        // /option1 /option2=xxx /option3="01 test space string"
        if (str_starts_with($optionsString, '/'))
        {
            $isOptionString = true;
        }

        // -option1 -option2=xxx -option3="01 test space string"
        if (str_starts_with($optionsString, '-'))
        {
            $isOptionString = true;
        }

        return $isOptionString;
    }

    public function addOption(option $option): void
    {
        if (!empty ($option->name))
        {
            // $this->options [$option->name] = $option;
            $this->options [] = $option;
        }
    }

    public function addOptionByValue(string $optionName, string $optionValue): void
    {
        $option = new option($optionName, $optionValue);

        $this->addOption($option);
    }

    /*
     * One line representation
     */
    public function __toString()
    {
        $optionsLine = '';

        foreach ($this->options as $option)
        {
            $optionsLine .= " " . $option;
        }

        return $optionsLine;
    }

    /*
     * Multi line representation
     */
    public function text(): string
    {
        $OutTxt = "";
        $OutTxt = "------------------------------------------" . PHP_EOL;
        $OutTxt .= "--- options ---" . PHP_EOL;

        $OutTxt .= "Options count: " . count($this->options) . PHP_EOL;

        foreach ($this->options as $option)
        {
            $OutTxt .= "   " . $option . PHP_EOL;
        }

        return $OutTxt;
    }

    public function hasOption(string $name = '', bool $isIgnoreCase = false): string
    {
        $hasOption = false;

        foreach ($this->options as $option)
        {
            if ($isIgnoreCase)
            {
                $hasOption = strtolower($option->name) === strtolower($name);
            }
            else
            {
                $hasOption = $option->name === $name;
            }

            if ($hasOption)
            {
                break;
            }
        }

        return ($hasOption);
    }

} // options
