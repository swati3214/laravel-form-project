<div>
    
    <form action="user_form" method="POST">
        @csrf
        <div class="form-details">
            <h1>USER REGISTRATION FORM </h1>
            <label for="fname">First Name</label>
            <input type="text"class="input-text" name="fname" id="fname">

            <label for="mname">Middle  Name</label>
            <input type="text" class="input-text" name="mname" id="mname">

            <label for="lname">Last Name</label>
            <input type="text" class="input-text" name="lname" id="lname">
            
            <label for="dob">Date of Birth</label>
            <input type="date" class="input-text" name="dob" id="dob">
            
            <label for="gender">Gender</label>
                <input type="radio" class="input-text-r" name="gender" id="male">Male
                 <input type="radio" class="input-text-r" name="gender" id="female">Female

            <label for="email">Email</label>
            <input type="email" class="input-text" name="email" id="email">

            <label for="password">Password</label>
            <input type="password" class="input-text"name="password" id="password">

            <label for="phone_no">Phone Number</label>
            <input type="number" class="input-text"name="phone_no" id="phone_no">
            
            <label for="country"> Country </label>
                <select name="country" id="country">
                    <option value="India" name="country">India</option>
                    <option value="Japan" name="country">Japan</option>
                    <option value="UK" name="country">UK</option>
                </select>
            <label for="t_c"></label>
                <input class="input-text-r"type="checkbox" name="t_c">Terms and Conditions Passed
          
        </div>
        
        <button name="submit">Submit</button>
    </form>

</div>
<style>
    label{
    display:block;
    margin-top:12px;
}

    h1{
        color:white;
        border:2px solid white;
    }
    .input-text,select{
       
    display:block;
    width:80%;
    margin:8px auto;
    padding:8px;
    border:2px solid orange;
    border-radius:8px;
        
        
    }
    form{
        background-color:orange;
        color:white;
        margin:20px auto ;
        width:600px;
        display:flex;
        flex-direction: column;
        border:2px solid red;
        animation: blinkForm 1s ease-in-out 3;
    }
    @keyframes blinkForm {
    0%   { opacity: 1; }
    50%  { opacity: 0.3; }
    100% { opacity: 1; }
        }
    
  button{
    margin: 10px auto;
    display: block;
    width: 30%;
    padding: 8px;
    border: 2px solid orange;
    border-radius: 8px;       
    background-color: white;
    color: orange;
    cursor: pointer;
    }
    .form-details{
    margin:30px;
    padding:20px;
     
    }


</style>
