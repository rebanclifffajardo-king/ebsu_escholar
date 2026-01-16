select a.id AS applicant_id, 
a.indi_culture AS tribe,
c.certofindigency AS indigent,
c.certoftaxparents AS eligible,
COUNT(f.id) AS num_siblings,
b.general_average AS grade,
d.status as father_status,
d.occupation as father_occupation,
e.status as mother_status,
e.occupation as mother_occupation
from tbl_applicant_personal_info a 
inner join tbl_educational_background b on a.id = b.applicant_id  
inner join tbl_applicant_file_req c on a.id = c.applicant_id
left join tbl_parent_statement_father d on a.id = d.applicant_id 
left join tbl_parent_statement_mother e on a.id = e.applicant_id 
inner join tbl_parent_statement_children f on a.id = f.applicant_id  
GROUP BY a.id;