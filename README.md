# Split and secured LocalSettings.php for Mediawiki 1.46+

## Secure

It is designed for configuring settings for using MediaWiki with SSL.

## Extensions

It is designed to load and configure the following extensions:

* AbuseFilter
* AntiSpoof
* Cite
* ConfirmEdit
* ContributionCredits
* ImageMap
* InputBox
* Lockdown
* Moderation
* ParserFunctions
* SpamBlacklist
* TitleBlacklist
* Translate
* UniversalLanguageSelector
* UserFunctions

## Usage

1. VERY IMPORTANT -> Create a backup copy of your current LocalSettings.php.

2. Copy the new LocalSettings.php script and the _Settings folder to your MediaWiki installation folder.

3. Transfer your settings from your previous LocalSettings.php to the following scripts:

* _Settings/Connection/Cache/Localhost.php
* _Settings/Connection/Database/Localhost.php
* _Settings/Connection/Directory/Localhost.php
* _Settings/Connection/Email/Localhost.php
* _Settings/Connection/Provider/Localhost.php
* _Settings/Connection/Server/Localhost.php
* _Settings/Connection/Tools/Localhost.php

Note: If your previous LocalSettings.php does not contain any settings suitable for one of the scripts, leave the corresponding script as it is.

4. Extensions

Download the missing extensions listed above and copy them to the `your-wiki-installation-folder/extensions` folder.

These are:

* AntiSpoof
* Lockdown
* Moderation

The following extensions are optional and enable translation or additional features:
* ContributionCredits
* Translate
* UniversalLanguageSelector
* UserFunctions

If you do not need them, delete the entries for these extensions in the file `_Settings/Extensions.php` and the file `_Settings/Security/Permissions.php`.

Also, delete the configuration files associated with these extensions in the `_Settings/Extensions` directory.

5. VERY IMPORTANT -> Run the MediaWiki database update script so that the missing tables are created.

Example: php -c php-local.ini maintenance/run.php update

6. If problems arise during the database update, check which tables could not be created and comment out the corresponding extension and its associated settings script in the `_Settings/Extensions.php` file.

Example:

#wfLoadExtension( 'AntiSpoof' );

#require_once EXTENSIONS_SETTINGS_PATH . 'AntiSpoof.php';

7. Once all steps have been successfully completed, your secured MediaWiki should be ready for use.

## Use on online servers

This LocalSettings.php file should work without issues on online servers as well. However, there is one point to note.

The script automatically detects whether it is running on localhost or on an internet server. It adjusts its settings accordingly, but you must make certain configurations yourself in the respective configuration files.

Therefore, you should create a suitable file for your hosting provider in each of the following folders:

* _Settings/Connection/Cache
* _Settings/Connection/Database
* _Settings/Connection/Directory
* _Settings/Connection/Email
* _Settings/Connection/Provider
* _Settings/Connection/Server
* _Settings/Connection/Tools

The easiest way to do this is to copy the `Localhost.php` file in each folder and paste the copy back into the same folder under a differnte name, ensuring that a copy of the original file exists there.

To do this, go into each folder, copy the `Localhost.php` file located there, and paste the copy back into the same folder using your hosting provider's name as the filename. Repeat this for all seven folders.

Here is what it might look like if your hosting provider is Ionos, for example:

* _Settings/Connection/Cache/Localhost.php
* _Settings/Connection/Cache/Ionos.php
* _Settings/Connection/Database/Localhost.php
* _Settings/Connection/Database/Ionos.php
* _Settings/Connection/Directory/Localhost.php
* _Settings/Connection/Directory/Ionos.php
* _Settings/Connection/Email/Localhost.php
* _Settings/Connection/Email/Ionos.php
* _Settings/Connection/Provider/Localhost.php
* _Settings/Connection/Provider/Ionos.php
* _Settings/Connection/Server/Localhost.php
* _Settings/Connection/Server/Ionos.php
* _Settings/Connection/Tools/Localhost.php
* _Settings/Connection/Tools/Ionos.php

Next, open each of these 7 files (example name: Ionos.php) and enter your hosting provider's details.

As a final step, you need to replace the string 'YourProviderName' in the file ._Settings/Connection.php with the provider name you used for the 7 config files, so that they are loaded correctly.

Example:

- require_once CONNECTION_SETTINGS_PATH . 'Server/Ionos.php';
- require_once CONNECTION_SETTINGS_PATH . 'Database/Ionos.php';
- ...

After that, your secured MediaWiki installation should also work without issues online.
