select a.id AS id,
concat(a.lastname,', ',a.firstname) AS name,
a.firstname as firstname,
a.lastname as lastname,
a.middlename as middlename,
a.sex AS gender,
d.Barangay AS barangay,
b.general_average AS average,
a.tribe AS tribe,
a.dateofFiling AS date_submit,
a.qualification AS qualification,
a.qual_type AS qual_type,
c.approve AS approve,
c.approval_date AS approval_date,
e.college AS course,
a.school_enroll,
f.School_name AS school,
a.typeofForm AS scholarship_id,
g.title AS scholarship,
a.barangay as brgy_id,
a.congdistrict as district
from a_applicant_personal_info a 
inner join a_educational_background b on a.id = b.applicant_id 
left join a_applicant_requirements c on a.id = c.applicant_id 
inner join tbl_districtbarangay d on a.barangay = d.Id 
inner join tbl_course e on a.course_enroll = e.id 
inner join tbl_school f on a.school_enroll = f.Id 
inner join tbl_scholarship g on a.typeofForm = g.id 