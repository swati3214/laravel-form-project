<div>

    <form action="user_form" method="POST">
        @csrf

        <div class="form-details">
            <h1>USER REGISTRATION FORM</h1>

            <!-- First Name -->
            <label for="fname">First Name</label>
            <input
                type="text"
                name="fname"
                id="fname"
                value="{{ old('fname') }}"
                class="input-text {{ $errors->has('fname') ? 'input-error' : '' }}"
            >
            @error('fname')
                <span class="error">{{ $message }}</span>
            @enderror

            <!-- Middle Name -->
            <label for="mname">Middle Name</label>
            <input
                type="text"
                name="mname"
                id="mname"
                value="{{ old('mname') }}"
                class="input-text {{ $errors->has('mname') ? 'input-error' : '' }}"
            >
            @error('mname')
                <span class="error">{{ $message }}</span>
            @enderror

            <!-- Last Name -->
            <label for="lname">Last Name</label>
            <input
                type="text"
                name="lname"
                id="lname"
                value="{{ old('lname') }}"
                class="input-text {{ $errors->has('lname') ? 'input-error' : '' }}"
            >
            @error('lname')
                <span class="error">{{ $message }}</span>
            @enderror

            <!-- DOB -->
            <label for="dob">Date of Birth</label>
            <input
                type="date"
                name="dob"
                id="dob"
                value="{{ old('dob') }}"
                class="input-text {{ $errors->has('dob') ? 'input-error' : '' }}"
            >
            @error('dob')
                <span class="error">{{ $message }}</span>
            @enderror

            <!-- Gender -->
            <label>Gender</label>
            <input type="radio" name="gender" value="Male" {{ old('gender')=='Male' ? 'checked' : '' }}> Male
            <input type="radio" name="gender" value="Female" {{ old('gender')=='Female' ? 'checked' : '' }}> Female
            <br>
            @error('gender')
                <span class="error">{{ $message }}</span>
            @enderror

            <!-- Email -->
            <label for="email">Email</label>
            <input
                type="email"
                name="email"
                id="email"
                value="{{ old('email') }}"
                class="input-text {{ $errors->has('email') ? 'input-error' : '' }}"
            >
            @error('email')
                <span class="error">{{ $message }}</span>
            @enderror

            <!-- Password -->
            <label for="password">Password</label>
            <input
                type="password"
                name="password"
                id="password"
                class="input-text {{ $errors->has('password') ? 'input-error' : '' }}"
            >
            @error('password')
                <span class="error">{{ $message }}</span>
            @enderror

            <!-- Phone -->
            <label for="phone_no">Phone Number</label>
            <input
                type="number"
                name="phone_no"
                id="phone_no"
                value="{{ old('phone_no') }}"
                class="input-text {{ $errors->has('phone_no') ? 'input-error' : '' }}"
            >
            @error('phone_no')
                <span class="error">{{ $message }}</span>
            @enderror

            <!-- Country -->
            <label for="country">Country</label>
            <select name="country" id="country" class="input-text">
                <option value="">Select</option>
                <option value="India" {{ old('country')=='India' ? 'selected' : '' }}>India</option>
                <option value="Japan" {{ old('country')=='Japan' ? 'selected' : '' }}>Japan</option>
                <option value="UK" {{ old('country')=='UK' ? 'selected' : '' }}>UK</option>
            </select>
            @error('country')
                <span class="error">{{ $message }}</span>
            @enderror

            <!-- Terms -->
            <label>
                <input type="checkbox" name="t_c" value="yes" {{ old('t_c') ? 'checked' : '' }}>
                Accept Terms & Conditions
            </label>
            @error('t_c')
                <span class="error">{{ $message }}</span>
            @enderror

        </div>

        <button type="submit">Submit</button>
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
    padding:5px;
    text-align:center;
}

.input-text, select{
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
    margin:20px auto;
    width:600px;
    display:flex;
    flex-direction:column;
}

button{
    margin:10px auto;
    width:30%;
    padding:8px;
    border:2px solid orange;
    border-radius:8px;
    background:white;
    color:orange;
    cursor:pointer;
}

.form-details{
    margin:30px;
    padding:20px;
}

.error{
    color:red;
    border:2px solid white;
    border-radius:20px;
    padding:4px;
    display:block;
    margin:5px auto;
    width:80%;
}

.input-error{
    border:2px solid white;
}
</style>
