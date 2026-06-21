
<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        *{
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
      margin: 0;
      font-family: Arial, sans-serif;
      display: flex;
        }
        
        .sidebar{
            width: 20%;
            height: 100%;
            background-color: #0b03679d;
            display: flex;
            flex-direction: column;
            padding: 5px;
            position: fixed;
            
        }
      .sidebar ul {
     list-style: none;
     padding: 0;
     margin: 20px 0;
   }

.sidebar li a{
  padding: 12px 10px;
  cursor: pointer;
  display: flex;
  color:white;
  align-items: center;
  text-decoration:none;
  transition: background 0.3s;
}
.sidebar li a:hover {
  background-color: #737679;
  border-radius: 4px;
}
.icon {
  margin-right: 10px;
 }
    .sidebar-title{
      background-image:linear-gradient(to right, rgb(215, 145, 14), rgb(210, 244, 17),rgb(17, 244, 244));
      background-clip: text;
        -webkit-text-fill-color: transparent;
       -webkit-backdrop-clip:text ;
        text-align: center;
        padding: 10px;
         font-size:2.1em;
         margin:5px;
        }
        @media (max-width: 1200px) {
            .sidebar {
                width: 25%;
                height: auto;
                position: relative;
            }
            
            .sidebar-title{
                font-size: 1.8em;
            }
        }
        @media (max-width: 700px) {
            .sidebar {
                width:30%;
            }
            .sidebar-title{
                font-size: 1.5em;
            }
        }
        </style>
</head>
<body>

  <div class="sidebar">
        <h1 class="sidebar-title">Admin</h1>
        <h1 class="sidebar-title">Dashboard</h1>
        <nav>
        <ul>
          <li><a href="dashboard.php"><i class="icon">🏠</i> Home</a></li>
          <li><a href="cabin_alloc.php"><i class="icon">🏢</i> Cabin Allocation</a></li>
          <li><a href="faculty_management.php"><i class="icon">👤</i> Faculty Management</a></li>
          <li><a href="student_management.php"><i class="icon">👤</i> Student Management</a></li>
          <li><a href="logout.php"><i class="icon">⏻</i> Logout</a></li>
        </ul>
      </nav>
    </div>
  
</body>
</html>