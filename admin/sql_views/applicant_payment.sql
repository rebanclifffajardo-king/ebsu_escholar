SELECT 
a.id, 
a.semester, 
b.entitlement, 
a.sem_status,
b.school_year, 
a.schedule_fee,
a.submit_grade,
a.tuition,
a.allowance,
b.id as school_year_id,
b.school_info_id, 
c.school_scholar_id
FROM tbl_user_school_schedule a 
INNER JOIN tbl_user_school_year b ON a.school_year_id=b.id 
INNER JOIN tbl_user_school_info c ON b.school_info_id=c.id  

/*
SELECT 
a.id, 
a.semester, 
b.entitlement, 
a.sem_status,
b.school_year, 
a.schedule_fee,
a.submit_grade,
a.tuition,
a.allowance,
b.id as school_year_id,
b.school_info_id, 
c.school_scholar_id,
d.grade
FROM tbl_user_school_schedule a 
INNER JOIN tbl_user_school_year b ON a.school_year_id=b.id 
INNER JOIN tbl_user_school_info c ON b.school_info_id=c.id 
INNER JOIN tbl_user_school_schedule d ON b.id=d.school_year_id 
*/