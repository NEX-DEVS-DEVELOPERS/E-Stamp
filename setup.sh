#!/bin/bash

# E-Stamp Online Database Setup Script
# This script sets up the database and creates the admin user

echo "🚀 Setting up E-Stamp Online Database..."
echo ""

# Check if MySQL is available
if ! command -v mysql &> /dev/null; then
    echo "❌ MySQL is not installed or not in PATH"
    echo "Please install MySQL first:"
    echo "sudo apt update && sudo apt install mysql-server"
    exit 1
fi

echo "✅ MySQL found"
echo ""

# Prompt for MySQL root password
echo "Please enter your MySQL root password (or press Enter if no password):"
read -s -p "MySQL Password: " mysql_password
echo ""

# Try to connect and create database
echo "📊 Creating database and tables..."

if [ -z "$mysql_password" ]; then
    mysql -u root < setup_database.sql
else
    mysql -u root -p"$mysql_password" < setup_database.sql
fi

if [ $? -eq 0 ]; then
    echo "✅ Database setup completed successfully!"
    echo ""
    echo "📋 Admin User Created:"
    echo "   Username: admin"
    echo "   Password: Pass123"
    echo "   Email: admin@estamp.com"
    echo "   Role: admin"
    echo ""
    echo "🌐 You can now login at: http://localhost:8000/login"
else
    echo "❌ Database setup failed!"
    echo ""
    echo "Please check your MySQL credentials and try again."
    echo "You can also run the SQL file manually:"
    echo "mysql -u root -p < setup_database.sql"
fi
