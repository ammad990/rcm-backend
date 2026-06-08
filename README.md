# **AR Proactive Workflows**

## Development setup

```sh
brew install php@8.3 # follow the instructions to add executable in your $PATH
brew link --overwrite --force php@8.3 # to make this version default
brew install grpc redis pcre2
pecl uninstall redis grpc && yes '' | pecl install redis grpc # install with default [no]

export CPPFLAGS="-I/opt/homebrew/include"
export LDFLAGS="-L/opt/homebrew/lib"
yes '' | pecl install igbinary pcov
```

We have to add following configuration to our shell, to make sure php 8.3 is configured properly:

```
If you need to have php@8.3 first in your PATH, run:
  echo 'export PATH="/opt/homebrew/opt/php@8.3/bin:$PATH"' >> ~/.zshrc
  echo 'export PATH="/opt/homebrew/opt/php@8.3/sbin:$PATH"' >> ~/.zshrc

For compilers to find php@8.3 you may need to set:
  export LDFLAGS="-L/opt/homebrew/opt/php@8.3/lib"
  export CPPFLAGS="-I/opt/homebrew/opt/php@8.3/include"
```

# Install composer

brew install composer
```

Verify that all dependencies installed properly:

```sh
php -m | grep redis
```

and copy `.env` file `cp .env.dev .env`

## For set up project

```sh
composer update
composer install

php artisan key:generate
php artisan storage:link
php artisan passport:keys
```

#### Laravel Telescope

We have [installed](https://laravel.com/docs/12.x/telescope#installation) telescope in development. don't forget to run: 

```sh
php artisan telescope:install
php artisan migrate:refresh  --path=database/migrations/2018_08_08_100000_create_telescope_entries_table.php
```

make sure you have `db` ready before you run this commands


### To start the project in development

```sh
php artisan serve
```

Follow the instructions from [infra](github.com/ar-proactive/workflows-infra) to make sure you have all dependencies up and runing.
When all services are started you should be able login to the system via url: 

* [Workflows Application](http://local.arpdev.org) - Main entry point
* [Telescope Dashboard](http://api.local.arpdev.org/telescope) for performance analyses
* [MailHog](http://mgmt.local.arpdev.org/) for checking outgoing emails

## Set up new company

Required data:

- Company external id (with this id will be pushed reports for import)
- Company name
- Admin email
- Admin password
- Positions list
- Reports list

Steps: 

1. Add settings for new company to SettingsSeed
2. Add positions for new company to PositionSeeder
3. Add relations for new company to CompanyRolePositionSeeder
4. Add relations for new company to ReportsSeed
5. Run:
    ```
        php artisan db:seed --class=CompanySeeder
    ```
6. configure company_reports table rows for company

7. Push first report (AR Aging) for creating facilities

8. Activate created facilities by admin panel

9. Create Workflow templates by admin panel and activate them.
    For activation need modify TemplatesRulesCompanySeed. Then run:
    ```
        php artisan db:seed --class=TemplatesRulesCompanySeed
    ```
10. Activate queues for new company in config/queue.php, add company id to field ['connections']['database']['queue']
11. Push next reports ...

## Integration new report for the import
 Add data for new report into the ReportsSeed: 
   1. Fell the new report data in array $reports
   2. Relate report with company in the array $companiesReports
    
        - update_interval_m - the time interval in minutes, after which need update balance data on import
        - update_start_time - start counting the time for update_interval_m,  before this time balance data will not be update
        - watch_date - set up true if it is the main company balance report, his last import date will be show on the dashboard
   3. Run ReportsSeed for company
 Create the command for import this report with related classes as for other reports
 Add created command to the commands list for schedule run in the Kernel.php
## Imports
### After change the logic which could be use report import
   Restart controller of processes on the server
   ```
    /etc/init.d/supervisor restart
   ```
### Manual import reports
   Add reports all type to queue 
   ```
    php artisan schedule:run
   ```
   Add report specific type to queue 
   The list commands for import the active types of reports in app/Console/Kernel.php
   ```
    php artisan import:(report name)
   ```
   Example command for run queues job locally for specific company
   ```
    php artisan queue:listen database --timeout=3600 --queue=company1 --tries=3
   ```
   Import report without queue
   ```
    php artisan import:(report name) --runSync=true
   ```
### Automatic import reports
 After successfully imported report will be had state = 1 in the table 'imports'.
 
 If the report have invalid the number of rows (report by balances) or invalid the structure of report headers, will be sent mail to the support, the report will be renamed to 'require_checking _{report_name}'.

 If on automatic import report happen unexpected error, after 3-th tries, the job for this report will be moved to `failad job` table, the report will be had state = 0 in the table 'imports', the type of imports for company  will be stopped

#### *How reimport failed reports*
If the report renamed because previous report of same type and company have the number of rows differed more than 7% and you have checked that it's correct:
    
    1. Find in the table 'imports' the record about previous report of same type and company with state = 1, update the number rows value  in column 'rows' onto  value which not difference more than 7% of number of the report rows  which was not imported
    2. Remove from the table 'imports' the records about not imported report (with state = 0)
    3. Delete from the name of the not imported report prefix 'require_checking'
    4. Import automatically will have restarted in 1-2 minutes depending on the load of the queue
    
    
 If the report renamed because it has invalid the structure of report headers and you fixed mistakes:
    
    1. Remove from the table 'imports' the records about not imported report (with state = 0)
    2. Delete from the name of the not imported report prefix 'require_checking'
    3. Import automatically will have restarted in 1-2 minutes depending on the load of the queue
 
 If during automatic import report happen the unexpected or expected error and you fixed it or want to restart import:
 
    1. Find in the table 'failed_jobs' the failed job id and retry the job by command:
    
    php artisan queue:retry {failad job id}

    
 
## Dashboard/Ar Aging update date
   On the company dashboard show last date of creation imported report which have in the table `company_report` column `watch_date` = 1 and in `imports` table column `event` has text 
'update balances'
   
   The table `company_report` column `watch_date` configure when creating company from seed ReportsSeed
   
   The table `imports` column `event` filling when report successfully imported. Import reports data logic in the folder app/Imports


## API Document generate
   ```
    php artisan scribe:generate
   ```

### About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 1500 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.
