select 
concat(a.lastname,', ',a.firstname) AS name,
a.applicant_photo AS applicant_photo,
b.college AS course,
c.School_name AS school,
a.address AS address,
a.contactnumber AS contactnumber,
a.tel_number AS tel_number,
j.email AS email,
j.fb_link AS fb_link, 
i.scholar_id AS scholar_id,
info.school_id AS school_id,
y.school_year AS school_year,
y.standing AS year_level,
y.entitlement AS entitlement,
i.applicant_id AS applicant_id
from tbl_user_scholar_id i 
left join tbl_user_school_info info on i.id = info.school_scholar_id 
left join tbl_user_school_year y on info.id = y.school_info_id 
left join tbl_user_school_schedule s on y.id = s.school_year_id
inner join tbl_applicant_personal_info a ON a.id=i.applicant_id 
inner join tbl_course b ON a.course_enroll = b.id  
inner join tbl_school c ON a.school_enroll = c.Id  
inner join tbl_user_account j ON j.id = i.applicant_id  