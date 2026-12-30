# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

PHP command line scripts for the maintenance of Joomla extensions: build the installable zip of a component, module, plugin or package, and change file headers, copyright years, `@since` lines, `use` lines and ini files in many files at once. Tasks are described in `*.tsk` files. No Composer, no test framework.

## Commands

`php` is not in the PATH. The `.bat` files use `e:\wamp64\bin\php\php8.4.5\php.exe`. Start the scripts from `src`: option files and debug defaults are relative to it.

```powershell
$php = "e:\wamp64\bin\php\php8.4.5\php.exe"
cd src

# Build one extension
& $php buildExtensionCmd.php -f ../../RSGallery2_J4_Dev/.buildPHP/build.tsk -o options_version_tsk/build_develop.opt

# Run one or several tasks of a file
& $php doFileTasksCmd.php -f ../../RSGallery2_J4_Dev/.cleanPHP/updateAll_fileHeaders.tsk

# Lint one file
& $php -l <file.php>
```

- **These scripts change files of other projects.** A build rewrites the manifest `*.xml` in the source project (creation date, version, copyright year), even with `-d`. The `.cleanPHP` tasks rewrite source files. Do not run them just to test a code change.
- `*Cmd.php` scripts contain a block of debug settings above `foreach ($options ...)` with many commented alternatives for fast switching: keep it. **A call without `-f`, `-c` or `-t` executes the debug task.**
- `doFileTasksCmd.php`: `-f`, `-c` and `-t` can be combined, `-o` option files are added to the first task only. `buildExtensionCmd.php` reads exactly one task and applies all `-o` files to it.
- The `*Cmd.php` files in the subfolders use `require_once '../autoload/autoload.php'`: start them from their own folder.

## Build files in the projects: `.buildPHP`

The build tasks are not in this repository but in the folder `.buildPHP` of the sibling projects (`RSGallery2_J4_Dev`, `JoomGallery_fith_dev`, `mod_jx_std_icons`, ...). `build.bat` there changes to `buildExtension\src` and calls `buildExtensionCmd.php`. A change of options here affects all of them.

`RSGallery2_J4_Dev\.buildPHP\build.tsk` without the commented lines:

```
task:buildExtension
/type=component
/srcRoot="../../RSGallery2_J4/src"
/buildDir="../../RSGallery2_J4_Dev/.packages"
/name=com_rsgallery2
/mani:isUpdateActCopyrightYear=true
```

The version is changed by the option file that `build.bat <mode>` selects from `src/options_version_tsk`:

| Mode | Option file | Active option | 5.3.2.7 becomes |
|---|---|---|---|
| `-d` develop | `build_develop.opt` | none | 5.3.2.7 |
| `-s` step | `build_step.opt` | `/isIncreaseBuild=true` | 5.3.2.8 |
| `-f` fix | `build_fix.opt` | `/isBuildFix=true` | 5.3.3 |
| `-r` release | `build_release.opt` | `/isBuildRelease=true` | 5.4.0 |
| `-m` major | `build_major.opt` | `/isIncreaseMajor=true` | 6.0.0 |

Header and cleanup tasks (`updateAll_fileHeaders.tsk` ...) are in the folder `.cleanPHP` of the same projects and use `doFileTasksCmd.php`.

## Architecture

- **`src/buildExtension.php`** builds by `/type`: `buildComponent()`, `buildModule()`, `buildPlugin()`, `buildPackage()`. Steps for a component: update the manifest, copy the files named in the manifest to `<buildDir>/tmp` (deleted before and after), zip as `<name>[.<prefixZipName>].<version>_<date>.zip`.
- **Options are passed down a chain** until one class accepts them: `fileNamesList` (`srcRoot`, `includeExt`, `isNoRecursion` ...) -> `baseBuildTasks` (`callerProjectId`) -> `manifestFile` -> `semVersionId` (version) -> `/mani:...` options -> `buildExtension` itself. A new option belongs in the class that uses it. Unknown options only print a message.
- **`src/doFileTasks.php`** maps task names to classes in a `switch`. File list tasks (`createFileNamesList`, `add2FilenamesList`, `clearFilenamesList`) collect files. `task:execute` calls `execute()` of the previous task again and is meant to use the collected list, but `assignFilesNames()` does not take the names over (known bug).
- **File tasks** consist of a class for many files (`updateAll_fileHeaders`), derived from `baseBuildTasks`, and one for a single file (`fileHeaderByFileData`).
- **`src/codeByCaller`** holds the differences between the projects (header, copyright, `@since` and `use` format). Factories select the class by `/callerProjectId`: `RSG2`, `JG` or `L4D`. The default is `rsg2`.
- Autoloading: `Finnern\BuildExtension\src\<folder>\<class>` maps to `src/<folder>/<class>.php`. File name and class name must match.

## `*.tsk` and `*.opt` files

- First line `task:<name>` (`options:<name>` in `*.opt`), then one option per line. No spaces around `=`. Lines starting with `//` are comments. A `*.tsk` file may contain several `task:` blocks.
- Flags: `/isFlag`, `=true` and `=1` are true, `=false` and `=0` are false. Always consume a flag with `$option->toBool()`: PHP takes the text `false` as true.
- The creation date in the manifest is always updated unless `/isDoNotUpdateCreationDate=true` is set.

## Roadmap

- **`/mani:...` options for the Joomla manifest file:** the idea is to have separate options for the elements and flags of the manifest `*.xml` (`manifestFile::assignOption()`, written by `requestVariables()`). This was started but not continued. State (tested 2026-12-30):
  - Working: flags `isUpdateCreationDate`, `isUpdateActCopyrightYear`; values `name`, `author`, `copyright`, `license`, `version`, `description`, `namespace`, `sinceYear`, `actYear`; attributes `extensionType`, `extensionVersion`, `extensionMethod`, `extensionGroup`.
  - Bug: `creationDate`, `authorEmail` and `authorUrl` do not change the existing element but add a second one in lower case (`<creationdate>`), because `assignOption()` converts the name with `strtolower()`.
  - To decide: `componentName`, `element` and `type` add new elements to the manifest. Are they needed?
- **Reevaluate `/extension=...`:** it is used in older `*.tsk` files and debug lines, but `buildExtension` does not support it and prints an error message. Decide whether it gets a function again or is removed there.
- **Bugs found while testing (2026-12-30):** tasks `clean4gitcheckin` (namespace `cleanUpLib` instead of `fileCleanUpLib`) and `exchangeAll_packages` (file is named `exchangeAll_packageLines.php`) stop with "class not found", `forceCreationDate` stops as `$name` is not initialized.

## Shared library `tasksLib`

Tasks, options, `baseExecuteTasks` and the file name classes come from the sibling repository `..\tasksLib` (`src/tasksLib`, `src/fileNamesLib`, namespace `Finnern\tasksLib\src`). `src/autoload/autoload.php` loads it from the folder beside this project.

- Task classes derive from `buildTasksLib/baseBuildTasks`, not directly from `baseExecuteTasks`: it adds `callerProjectId` and `assignBaseOption()`.
- The library is used directly from its working folder: a change there affects this project, apiByCurlHtml and maintainWebsite at once. Run `php ..\tasksLib\src\tasksLib_regressionTests\tasksLib_tests.php` after each change.
- Do not add project-specific code to the library.
- `baseExecuteTasks` must not extend `task`, because `forceCreationDate` and `increaseVersionId` have a private `$name`.
- Known bugs of the library are listed in its README.
