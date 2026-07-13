CREATE TABLE tbl_user (
  id_user INT AUTO_INCREMENT,
  u_username VARCHAR (25) UNIQUE,
  u_password VARCHAR (255), 
  CONSTRAINT PK_tbl_user PRIMARY KEY (id_user)
)