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

composer update
composer install
php artisan storage:link
php artisan key:generate
php artisan optimize:clear
php artisan passport:keys
echo "🎬 BACKEND start supervisord"
supervisord -c /etc/supervisord.conf
