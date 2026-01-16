select a.*,
concat(a.lastname,', ',a.firstname) AS name,
b.title AS scholarship_name,
c.School_name AS school_name,
d.college AS course_name
from tbl_tmp_graduate_accnt a  
inner join tbl_scholarship b on a.scholarship = b.id 
inner join tbl_school c on a.school = c.Id 
inner join tbl_course d on a.course = d.id 