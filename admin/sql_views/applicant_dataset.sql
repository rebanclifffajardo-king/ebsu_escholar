select a.id AS id,
concat(a.lastname,', ',a.firstname) AS name,
a.congdistrict as district,
e.college AS course,
f.School_name AS school,
a.indi_culture AS indigent,
a.diff_abled AS pwd,
g.title AS scholarship
from tbl_applicant_personal_info a 
inner join tbl_educational_background b on a.id = b.applicant_id 
inner join tbl_districtbarangay d on a.barangay = d.Id 
inner join tbl_course e on a.course_enroll = e.id 
inner join tbl_school f on a.school_enroll = f.Id 
inner join tbl_scholarship g on a.typeofForm = g.id;