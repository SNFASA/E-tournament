<title>E-Tournament</title>
<link rel="shortcut icon" type="icon/image/png" href="assets/smks.png">
<link rel="stylesheet" href="login.css">
    <div class="hero">
        <div class="titile"><h3>E-Tournament</h3></div>
         <div class="form-box">
            
             <div class="button-box">
                 <div id="btn"></div>
                 <button type="button" class="login-btn" onclick="login()"> Sign In</button>
                 <button type="button" class="login-btn" onclick="Signup()">Sign up</button>
             </div>

             <form id="login" class="input-group" action="login.php" method =post>
                 <input style=" color: black;" type="text" class="input-field" name="userid" placeholder="userID"  required>
                 <input  style=" color: black;"type="password" class="input-field" name="password" placeholder="password"  required>
                 <button type="submit" class="submit-btn">Log in</button>
             </form>
                <!--Menyediakan form untuk daftar masuk -->
             <form id="Signup"  class="input-group" action="signup.php" method=post>
                <input style=" color: black;" type="text" class="input-field" name="TeacherID" placeholder="TeacherID" required>
                <input  style=" color: black;" type="text" class="input-field"  name="TeacherName" placeholder="TeacherName" required>
                <input style="color: black;" type="text" class="input-field" name="HouseID" placeholder="HouseID" required>
                <input  style=" color: black;"type="password" class="input-field" name="Password" placeholder="Password" required>
                <button type="submit" class="submit-btn">Signup</button>
            </form>
         </div>
    </div>

    <style>
        ::placeholder {
        color: black;
        opacity: 1; /* Firefox */
        }
        
    </style>

    <script>
         var x = document.getElementById("login");
         var y = document.getElementById("Signup");
         var z = document.getElementById("btn");

         function Signup(){
             x.style.left = "-400px"
             y.style.left = "50px"
             z.style.left = "110px"
         }

         
         function login(){
             x.style.left = "50px"
             y.style.left = "450px"
             z.style.left = "0"
         }
    </script>