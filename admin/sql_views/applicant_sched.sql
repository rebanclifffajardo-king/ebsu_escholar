select
concat(a.lastname,', ',a.firstname) AS name,
a.applicant_photo AS pic,
c.School_name AS school,
b.college AS course,
a.typeofForm AS scholarship_id,
d.title AS scholarship,
i.id,
i.scholar_id AS scholar_id,
i.status AS status,
i.applicant_id AS applicant_id,
info.id AS info_id,
info.course_id AS course_id,
info.course_duration AS course_duration,
info.school_system AS school_system,
info.school_id AS school_id,
info.school_scholar_id AS school_scholar_id,
y.id AS year_id,
y.standing AS standing,
y.school_year AS school_year,
y.entitlement AS entitlement,
y.school_info_id AS school_info_id,
s.id AS schedule_id,
s.sem_status AS sem_status,
s.semester AS semester,
s.schedule_fee AS schedule_fee,
s.submit_grade AS submit_grade,
s.tuition AS tuition,
s.allowance AS allowance,
s.grade AS grade,
s.school_year_id AS school_year_id 
from tbl_user_scholar_id i 
left join tbl_user_school_info info on i.id = info.school_scholar_id 
left join tbl_user_school_year y on info.id = y.school_info_id 
left join tbl_user_school_schedule s on y.id = s.school_year_id
inner join tbl_applicant_personal_info a ON a.id=i.applicant_id 
inner join tbl_course b ON a.course_enroll = b.id  
inner join tbl_school c ON a.school_enroll = c.Id 
inner join tbl_scholarship d ON a.typeofForm = d.id 