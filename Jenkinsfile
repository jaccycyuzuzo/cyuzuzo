pipeline {
    agent any
    
    stages {
        stage('Checkout') {
            steps {
                echo 'Checkout stage running'
                checkout scm
            }
        }
        
        stage('Build') {
            steps {
                echo 'Build stage running'
                sh 'docker-compose build'
            }
        }
        
        stage('Test') {
            steps {
                echo 'Test stage running'
                // Add your tests here
                sh 'echo "Running tests..."'
            }
        }
        
        stage('Deploy') {
            steps {
                echo 'Deploy stage running'
                sh 'docker-compose up -d'
            }
        }
        
        stage('Integration Test') {
            steps {
                echo 'Integration Test stage running'
                sh 'sleep 30 && curl -f http://localhost:8080 || exit 1'
            }
        }
    }
    
    post {
        always {
            echo 'Pipeline completed'
            sh 'docker-compose down'
        }
    }
}
