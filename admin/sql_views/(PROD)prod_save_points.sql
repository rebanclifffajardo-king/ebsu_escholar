BEGIN 
INSERT INTO tbl_points(point_grade,point_eco_stat,points_emp_stat,points_siblings,points_scholar,applicant_id)
VALUES(PNT_GRADE, PNT_ECO_STAT, PNT_ES, PNT_SIB, PNT_SCH, APP_ID)
ON DUPLICATE KEY UPDATE
  point_grade = VALUES(point_grade),
  point_eco_stat = VALUES(point_eco_stat),
  points_emp_stat = VALUES(points_emp_stat),
  points_siblings = VALUES(points_siblings),
  points_scholar = VALUES(points_scholar),
  applicant_id = VALUES(applicant_id);
END
