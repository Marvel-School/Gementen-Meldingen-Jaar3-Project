# Contributing to Gemeente Klachtensysteem

We welcome contributions to the Gemeente Klachtensysteem project! This document provides guidelines for contributing to the project.

## Table of Contents

1. [Code of Conduct](#code-of-conduct)
2. [Getting Started](#getting-started)
3. [Development Setup](#development-setup)
4. [Contributing Process](#contributing-process)
5. [Coding Standards](#coding-standards)
6. [Testing Guidelines](#testing-guidelines)
7. [Documentation](#documentation)
8. [Security](#security)

## Code of Conduct

### Our Pledge

We are committed to providing a welcoming and inclusive environment for all contributors, regardless of background, experience level, or identity.

### Expected Behavior

-   Use welcoming and inclusive language
-   Be respectful of differing viewpoints and experiences
-   Gracefully accept constructive criticism
-   Focus on what is best for the community
-   Show empathy towards other community members

### Unacceptable Behavior

-   Harassment, discrimination, or offensive comments
-   Personal attacks or trolling
-   Publishing private information without permission
-   Any conduct that would be inappropriate in a professional setting

## Getting Started

### Prerequisites

Before contributing, ensure you have:

-   PHP 8.2 or higher
-   Composer 2.x
-   Node.js 18+
-   MySQL 8.0+ or PostgreSQL 13+
-   Git
-   Basic knowledge of Laravel framework

### Development Environment

1. **Fork the repository** on GitHub
2. **Clone your fork** locally:

    ```bash
    git clone https://github.com/your-username/gemeente-klachtensysteem.git
    cd gemeente-klachtensysteem
    ```

3. **Set up the development environment**:

    ```bash
    # Install PHP dependencies
    composer install

    # Install Node.js dependencies
    npm install

    # Copy environment file
    cp .env.example .env

    # Generate application key
    php artisan key:generate

    # Set up database
    php artisan migrate
    php artisan db:seed
    ```

4. **Start development servers**:

    ```bash
    # Start Laravel development server
    php artisan serve

    # Start Vite development server (in another terminal)
    npm run dev
    ```

## Development Setup

### Branch Strategy

-   **main**: Production-ready code
-   **develop**: Integration branch for features
-   **feature/**: New features (`feature/complaint-categories`)
-   **bugfix/**: Bug fixes (`bugfix/file-upload-validation`)
-   **hotfix/**: Critical production fixes (`hotfix/security-patch`)

### Workflow

1. **Create a feature branch**:

    ```bash
    git checkout -b feature/your-feature-name
    ```

2. **Make your changes** following coding standards

3. **Test your changes**:

    ```bash
    php artisan test
    npm run test
    ```

4. **Commit your changes**:

    ```bash
    git add .
    git commit -m "feat: add new complaint category validation"
    ```

5. **Push to your fork**:

    ```bash
    git push origin feature/your-feature-name
    ```

6. **Create a Pull Request** on GitHub

## Contributing Process

### Types of Contributions

#### Bug Reports

-   Use the bug report template
-   Include steps to reproduce
-   Provide expected vs actual behavior
-   Include relevant logs or screenshots
-   Test on latest version first

#### Feature Requests

-   Use the feature request template
-   Explain the use case and benefits
-   Consider backwards compatibility
-   Discuss implementation approach

#### Code Contributions

-   Follow the coding standards
-   Include appropriate tests
-   Update documentation
-   Ensure CI passes

### Pull Request Process

1. **Before submitting**:

    - Ensure all tests pass
    - Update documentation if needed
    - Follow commit message conventions
    - Rebase on latest main branch

2. **Pull Request Requirements**:

    - Clear title and description
    - Reference related issues
    - Include testing instructions
    - Screenshots for UI changes

3. **Review Process**:

    - Code review by maintainers
    - Automated testing via CI
    - Security review for sensitive changes
    - Performance impact assessment

4. **Merge Requirements**:
    - All CI checks passing
    - At least one approving review
    - No merge conflicts
    - Documentation updated

## Coding Standards

### PHP Standards

Follow **PSR-12** coding standard:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Klacht;

class KlachtController extends Controller
{
    /**
     * Store a new complaint.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'naam' => 'required|string|max:100',
            'email' => 'required|email',
            'categorie' => 'required|in:straatverlichting,zwerfvuil,groenvoorziening,wegdek,overig',
        ]);

        $klacht = Klacht::create($validated);

        return redirect()
            ->route('klacht.success', $klacht)
            ->with('success', 'Klacht succesvol ingediend.');
    }
}
```

### Laravel Best Practices

-   Use **Eloquent ORM** instead of raw queries
-   Implement **Form Requests** for validation
-   Use **Resource Controllers** for RESTful operations
-   Follow **Repository Pattern** for complex queries
-   Implement **Service Classes** for business logic

### Frontend Standards

#### CSS (Tailwind)

```html
<!-- Use semantic class names -->
<div class="bg-white shadow-sm border border-gray-200 rounded-lg p-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Klacht Details</h2>
</div>
```

#### JavaScript

```javascript
// Use modern ES6+ syntax
const submitForm = async (formData) => {
    try {
        const response = await fetch("/klacht/indienen", {
            method: "POST",
            body: formData,
            headers: {
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
            },
        });

        if (!response.ok) {
            throw new Error("Network response was not ok");
        }

        return await response.json();
    } catch (error) {
        console.error("Error submitting form:", error);
        throw error;
    }
};
```

### Database Standards

#### Migrations

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('klachten', function (Blueprint $table) {
            $table->id();
            $table->string('naam', 100);
            $table->string('email');
            $table->enum('categorie', ['straatverlichting', 'zwerfvuil', 'groenvoorziening', 'wegdek', 'overig']);
            $table->text('beschrijving');
            $table->string('adres')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->enum('status', ['open', 'in_behandeling', 'gesloten'])->default('open');
            $table->ipAddress('ip_adres');
            $table->timestamps();
            $table->softDeletes();

            // Indexes for performance
            $table->index(['status', 'created_at']);
            $table->index(['categorie', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('klachten');
    }
};
```

### Commit Message Convention

Use **Conventional Commits** format:

```
type(scope): description

[optional body]

[optional footer]
```

**Types**:

-   `feat`: New feature
-   `fix`: Bug fix
-   `docs`: Documentation changes
-   `style`: Code style changes (formatting, etc.)
-   `refactor`: Code refactoring
-   `test`: Adding or updating tests
-   `chore`: Maintenance tasks

**Examples**:

```
feat(complaints): add photo upload validation
fix(admin): resolve dashboard statistics calculation
docs(readme): update installation instructions
test(integration): add complete workflow test
```

## Testing Guidelines

### Test Structure

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Klacht;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KlachtSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Setup test data
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_user_can_submit_complaint_with_valid_data(): void
    {
        $complaintData = [
            'naam' => 'Jan Janssen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Kapotte straatlamp',
            'adres' => 'Hoofdstraat 1, Amsterdam',
        ];

        $response = $this->post('/klacht/indienen', $complaintData);

        $response->assertRedirect();
        $this->assertDatabaseHas('klachten', [
            'naam' => 'Jan Janssen',
            'email' => 'jan@example.com',
        ]);
    }

    public function test_complaint_submission_requires_valid_email(): void
    {
        $complaintData = [
            'naam' => 'Jan Janssen',
            'email' => 'invalid-email',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
        ];

        $response = $this->post('/klacht/indienen', $complaintData);

        $response->assertSessionHasErrors(['email']);
    }
}
```

### Test Coverage

Aim for **80%+ code coverage**:

```bash
# Run tests with coverage
php artisan test --coverage

# Generate HTML coverage report
php artisan test --coverage-html coverage-report
```

### Test Categories

1. **Unit Tests**: Test individual methods and classes
2. **Feature Tests**: Test complete user workflows
3. **Integration Tests**: Test component interactions
4. **Browser Tests**: Test UI functionality (if using Laravel Dusk)

## Documentation

### Code Documentation

```php
<?php

/**
 * Process and store uploaded photos for a complaint.
 *
 * @param Klacht $klacht The complaint to attach photos to
 * @param array|null $files Array of uploaded files
 * @return array Array containing uploaded files and any errors
 *
 * @throws \Exception When file storage fails
 */
public function processUploads(Klacht $klacht, ?array $files): array
{
    // Implementation...
}
```

### API Documentation

Document all API endpoints:

```php
/**
 * @api {get} /admin/api/klachten Get complaint markers
 * @apiName GetComplaintMarkers
 * @apiGroup Admin
 *
 * @apiDescription Retrieve all complaint markers for map display
 *
 * @apiSuccess {Object[]} markers Array of complaint markers
 * @apiSuccess {Number} markers.id Complaint ID
 * @apiSuccess {Number} markers.latitude GPS latitude
 * @apiSuccess {Number} markers.longitude GPS longitude
 * @apiSuccess {String} markers.status Complaint status
 * @apiSuccess {String} markers.categorie Complaint category
 *
 * @apiSuccessExample {json} Success Response:
 * [
 *   {
 *     "id": 1,
 *     "latitude": 52.3676,
 *     "longitude": 4.9041,
 *     "status": "open",
 *     "categorie": "straatverlichting"
 *   }
 * ]
 */
```

### README Updates

When adding features, update:

-   Installation instructions
-   Configuration options
-   Usage examples
-   Troubleshooting section

## Security

### Security Guidelines

1. **Input Validation**: Always validate and sanitize user input
2. **Output Escaping**: Use Blade's automatic escaping
3. **SQL Injection**: Use Eloquent ORM or prepared statements
4. **File Uploads**: Validate file types, sizes, and content
5. **Authentication**: Use Laravel's built-in authentication
6. **Authorization**: Implement proper access controls

### Security Review Process

Security-sensitive changes require:

-   Security team review
-   Penetration testing (for major changes)
-   Documentation of security implications
-   Update of security guidelines if needed

### Reporting Security Issues

**DO NOT** create public issues for security vulnerabilities.

Instead:

1. Email security@gemeente.nl
2. Include detailed description
3. Provide steps to reproduce
4. Wait for acknowledgment before disclosure

## Release Process

### Version Numbering

Follow **Semantic Versioning**:

-   **MAJOR**: Breaking changes
-   **MINOR**: New features (backwards compatible)
-   **PATCH**: Bug fixes (backwards compatible)

### Release Checklist

Before releasing:

-   [ ] All tests passing
-   [ ] Documentation updated
-   [ ] CHANGELOG.md updated
-   [ ] Security review completed
-   [ ] Performance testing done
-   [ ] Browser compatibility verified
-   [ ] Database migrations tested

## Getting Help

### Resources

-   **Documentation**: Check the `docs/` folder
-   **Issues**: Search existing GitHub issues
-   **Discussions**: Use GitHub Discussions for questions
-   **Email**: Contact the development team

### Communication Channels

-   **GitHub Issues**: Bug reports and feature requests
-   **GitHub Discussions**: General questions and ideas
-   **Email**: security@gemeente.nl (security issues only)
-   **Slack**: #gemeente-klachten (internal team)

## Recognition

Contributors will be recognized in:

-   CONTRIBUTORS.md file
-   Release notes
-   Project documentation
-   Annual contributor report

Thank you for contributing to the Gemeente Klachtensysteem project!

---

_This document is living and will be updated as the project evolves._
