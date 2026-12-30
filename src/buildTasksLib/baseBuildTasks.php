<?php

namespace Finnern\BuildExtension\src\buildTasksLib;

use Finnern\tasksLib\src\tasksLib\baseExecuteTasks;
use Finnern\tasksLib\src\tasksLib\option;

/**
 * Base class of the tasks in this project
 * Adds the option callerProjectId to the base class of the shared library tasksLib
 */
class baseBuildTasks extends baseExecuteTasks
{
    // selects project specific code, see folder codeByCaller
    public string $callerProjectId = "";

    /*--------------------------------------------------------------------
    construction
    --------------------------------------------------------------------*/

    public function __construct(string $srcRoot = "", bool $isNoRecursion = false)
    {
        $this->callerProjectId = 'rsg2';

        parent::__construct($srcRoot, $isNoRecursion);
    }

    /**
     * @param   option  $option
     *
     * @return bool true on option is consumed
     */
    public function assignOption(option $option): bool
    {
        $isOptionConsumed = parent::assignOption($option);

        if (!$isOptionConsumed)
        {
            switch (strtolower($option->name))
            {
                case strtolower('callerProjectId'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $this->callerProjectId = $option->value;
                    $isOptionConsumed      = true;
                    break;
            } // switch
        }

        return $isOptionConsumed;
    }

    // ToDo: should be overridden in each class derived from this class or removed for each PHP file
    public function assignBaseOption(option $option): bool
    {
        return false;
    }

} // class
