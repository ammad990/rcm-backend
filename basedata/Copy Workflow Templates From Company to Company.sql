SET @from_company_id = 5;
SET @to_company_id = 9;
#----------------------Copy Workflows Templates


SET @main_task_admin = 481;

CREATE table temporary_table AS SELECT * FROM workflow_templates WHERE company_id = @from_company_id and deleted_at is null and code NOT IN (25,26);;
ALTER TABLE `temporary_table` CHANGE `id` `id` BIGINT UNSIGNED NULL DEFAULT NULL;

UPDATE temporary_table SET id=NULL, creator_id = @main_task_admin, company_id = @to_company_id, state = 0, editor_id = null;
SET  @max_exist_code := (select max(`code`) from  workflow_templates);
UPDATE temporary_table SET code = @max_exist_code := (@max_exist_code+1) where code NOT IN (25,26) ;

#change code to unique code in workflow_templates
#change development_rule_ids  UPDATE temporary_table SET development_rule_ids = REPLACE(development_rule_ids, 6, 61);
INSERT INTO workflow_templates SELECT * FROM temporary_table;
# check/change order 'Waiting for payment', '-- Needs Workflow --', it need be at last

DROP TABLE temporary_table

#----------------------Copy Task Owner Rules

CREATE table temporary_table AS SELECT * FROM task_owner_rules WHERE company_id = @from_company_id
ALTER TABLE `temporary_table` CHANGE `id` `id` BIGINT UNSIGNED NULL DEFAULT NULL;

SET  @max_exist_code := (select max(`code`) from  task_owner_rules);
UPDATE temporary_table SET code = @max_exist_code := (@max_exist_code+1), id=NULL, company_id = @to_company_id, editor_id = null where code is not null ;

INSERT INTO task_owner_rules SELECT * FROM temporary_table;
DROP TABLE temporary_table

#----------------------Copy Task Templates

CREATE table temporary_table AS SELECT `task_templates`.* FROM `task_templates` join workflow_templates on task_templates.workflow_template_id = workflow_templates.id where workflow_templates.company_id = @from_company_id and `task_templates`.deleted_at is null
ALTER TABLE `temporary_table` CHANGE `id` `id` BIGINT UNSIGNED NULL DEFAULT NULL;

SET  @max_exist_code := (select max(`code`) from  task_templates);
UPDATE temporary_table SET code = @max_exist_code := (@max_exist_code+1),  id=NULL, editor_id = null where code is not null ;

#update owner_rule_id
#select owner_rule_id from temporary_table group by owner_rule_id
#SET @old = 8;
#update temporary_table set owner_rule_id = (select id from task_owner_rules where
#    name = (select name from task_owner_rules where id = @old) and company_id = @to_company_id)
#    where owner_rule_id = @old
#change workflow_template_id
#select workflow_template_id from temporary_table group by workflow_template_id
#SET @old = 267;
#update temporary_table set workflow_template_id = (
#    select id from workflow_templates
#    where name = (select name from workflow_templates where id = @old) and company_id = @to_company_id
#    ) where workflow_template_id = @old

INSERT INTO task_templates SELECT * FROM temporary_table;
DROP TABLE temporary_table
