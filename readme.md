# Quiz App - PHP Session Backend

## Setup:
1. Import `database.sql` to MySQL
2. Update `config.php` with your database credentials
3. Test user: username=`testuser`, password=`test123`

## API Endpoints:
- `POST login.php` - Login with username/password
- `GET take_quiz.php` - Start new quiz
- `POST submit_answer.php` - Submit answer
- `GET quiz_results.php` - Get results
- `GET logout.php` - Logout

## Session Handling:
- Uses PHP sessions to track quiz progress
- Automatically persists between requests
- Secure user authentication