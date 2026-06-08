#!/bin/bash
echo "🎬 BACKEND entrypoint.sh: [$(whoami)] [PHP $(php -r 'echo phpversion();')]"

#echo "🎬 BACKEND Start php-fpm"
#php-fpm -F

mkdir -p /var/www/backend/reports/archive && \
cd /var/www/backend/reports/archive && \
mkdir -p ARAging24ReportImport \
         ARAgingHealthpacImport \
         ARAgingKleinImport \
         ARAgingReportImport \
         ARbyPayerCategoryandPayerImport \
         ActionSummaryReportImport \
         AppointmentAnalysisImport \
         CentralReachAuthorizationsReportImport \
         CentralReachContactsImport \
         CentralReachReceivablesWithBucketsByDateOfServiceImport \
         DetailedCensusReportImport \
         DetailedCensusReportNewImport \
         EligibilityTransactionHistoryReportImport \
         FacilityAddressImport \
         KleinCensusReportImport \
         OptimaTherapyReportImport \
         PCC_Resident_List_Report_Import \
         PCC_UB_Claims_In_Edit_Submit_Import \
         PCC_UB_Claims_Not_Generated_Import \
         PCC_UB_Claims_Stuck_In_Trials_Import \
         PayerSetupInformationReportImport \
         ResidentInsuranceSetupReportImport && \
cd -

#composer config --no-plugins allow-plugins.php-http/discovery true
#composer require laravel/telescope
#php artisan telescope:install
#php artisan migrate:refresh --path=vendor/laravel/telescope/database/migrations
##php artisan passport:keys
###php artisan migrate

sed -i "s/\'web\',/\'web\', \'auth\.basic\',/g"  /var/www/backend/config/telescope.php

echo "🎬 BACKEND start supervisord"
supervisord -c /etc/supervisord.conf
