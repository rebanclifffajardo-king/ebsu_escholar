BEGIN
SELECT COUNT(id) INTO total_new FROM tbl_applicant_personal_info WHERE DATE_FORMAT(dateofFiling, '%Y-%m-%d')=CURDATE();
SELECT COUNT(id) INTO tot_applicants FROM tbl_applicant_personal_info;
SELECT COUNT(id) INTO tot_scholars FROM tbl_applicant_personal_info WHERE qualification='approved';
SELECT COUNT(id) INTO tot_schools FROM tbl_inst_accnt;
SELECT COUNT(id) INTO tot_alumni FROM tbl_graduate_accnt;
SELECT COUNT(id) INTO total_archive FROM a_applicant_personal_info;
END