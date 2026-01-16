SELECT a.id,a.schoolname FROM tbl_inst_accnt a
LEFT JOIN tbl_applicant_personal_info b ON a.school_id=b.school_enroll 
WHERE b.id=STUDENT_ID