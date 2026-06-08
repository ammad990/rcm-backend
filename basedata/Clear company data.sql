SET @company_id = id;

DELETE tasks FROM `tasks` JOIN residents ON residents.id = tasks.resident_id WHERE residents.company_id = @company_id;
DELETE workflows FROM `workflows` JOIN residents ON residents.id = workflows.resident_id WHERE residents.company_id = @company_id;
UPDATE balances JOIN residents ON residents.id = balances.resident_id SET  deleted_at = now() WHERE residents.company_id = @company_id;

/*----*/

SET @company_id = id;

DELETE notes FROM `notes` JOIN residents ON notes.notable_id = residents.id AND notes.notable_type = 'App\\Models\\Resident' WHERE residents.company_id = @company_id;
DELETE notes FROM `notes` JOIN tasks ON notes.notable_id = tasks.id AND notes.notable_type = 'App\\Models\\Task' JOIN residents ON tasks.resident_id = residents.id WHERE residents.company_id  = @company_id;
DELETE notes FROM `notes` JOIN balances ON notes.notable_id = balances.id AND notes.notable_type = 'App\\Models\\Balance' JOIN residents ON balances.resident_id = residents.id WHERE residents.company_id  = @company_id;
DELETE bucket_details from `bucket_details` JOIN balances on balances.id = bucket_details.balance_id  JOIN residents ON balances.resident_id = residents.id WHERE residents.company_id = @company_id;
DELETE bucket_notes from `bucket_notes` JOIN balances on balances.id = bucket_notes.balance_id  JOIN residents ON balances.resident_id = residents.id WHERE residents.company_id = @company_id;


DELETE tasks FROM `tasks` JOIN residents ON residents.id = tasks.resident_id WHERE residents.company_id = @company_id;
DELETE workflows FROM `workflows` JOIN residents ON residents.id = workflows.resident_id WHERE residents.company_id = @company_id;
DELETE notes_emr  FROM `notes_emr` JOIN residents ON residents.id = notes_emr.resident_id WHERE residents.company_id = @company_id;
DELETE balances  FROM `balances` JOIN residents ON residents.id = balances.resident_id WHERE residents.company_id = @company_id;
DELETE FROM `residents` WHERE company_id = @company_id;


/*---Delete Workflows with relation*/
SET @company_id = id; /*6*/
SET @workflow_template_id = id; /*123*/

DELETE tasks FROM `tasks` JOIN residents ON residents.id = tasks.resident_id
JOIN workflows on workflows.id = tasks.workflow_id WHERE residents.company_id = @company_id AND workflows.workflow_template_id = @workflow_template_id;
DELETE workflows FROM `workflows` JOIN residents ON residents.id = workflows.resident_id WHERE residents.company_id = @company_id AND workflows.workflow_template_id = @workflow_template_id;

/*---Get Balances by Resident */
SELECT
    facilities.name AS facility_name,
    residents.id AS id,
    residents.first_name AS first_name,
    residents.last_name AS last_name,
    residents.middle_name AS middle_name,
    COUNT(IF(balances.deleted_at IS NULL,  1, NULL)) AS count_active_balances,
    COUNT(IF(balances.deleted_at IS NOT NULL,  1, NULL)) AS count_not_active_balances
FROM residents
    JOIN balances ON residents.id = balances.resident_id
    JOIN facilities ON residents.facility_id = facilities.id
where residents.company_id=7
GROUP BY (residents.id)
ORDER BY count_not_active_balances DESC , count_active_balances
